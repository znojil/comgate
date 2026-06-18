<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases;

use Tester\Assert;
use Znojil\Comgate;
use Znojil\Http\Message\Response;

require __DIR__ . '/../bootstrap.php';

/**
 * @testCase
 */
final class ClientTest extends \Tester\TestCase{

	use \Znojil\Comgate\Tests\Fixtures\PaymentDTOGetter;

	protected function tearDown(): void{
		parent::tearDown();
		\Mockery::close();
	}

	public function testSend(): void{
		$httpClient = \Mockery::mock(Comgate\Http\Client::class);
		$httpClient->shouldReceive('send')
			->once()
			->with(
				'POST',
				\Mockery::on(fn(\Psr\Http\Message\UriInterface $uri): bool => str_contains((string) $uri, '/methods')),
				\Mockery::on(function (array $headers): bool{
					return array_key_exists('Content-Type', $headers) && $headers['Content-Type'] === 'application/x-www-form-urlencoded';
				}),
				\Mockery::on(function (array $data): bool{
					return (array_key_exists('merchant', $data) && $data['merchant'] === '0123')
						&& (array_key_exists('secret', $data) && $data['secret'] === 'my-secret')
						&& (array_key_exists('type', $data) && $data['type'] === Comgate\Enum\DataFormatType::Json->value)
						&& (array_key_exists('lang', $data) && $data['lang'] === Comgate\Enum\Lang::Czech->value)
						&& !array_key_exists('test', $data); // not testable
				}),
				\Mockery::any()
			)
			->andReturn(new Response(200, body: '{"methods": []}'));

		$response = (new Comgate\Client(new Comgate\Config('0123', 'my-secret', true), $httpClient))
			->send(new Comgate\Request\MethodsRequest(Comgate\Enum\Lang::Czech));

		Assert::same([], $response);
	}

	public function testSendWithTestParam(): void{
		$httpClient = \Mockery::mock(Comgate\Http\Client::class);
		$httpClient->shouldReceive('send')
			->once()
			->with(
				'POST',
				\Mockery::any(),
				\Mockery::any(),
				\Mockery::on(function (array $data): bool{
					return array_key_exists('test', $data) && $data['test'] === 'true';
				}),
				\Mockery::any()
			)
			->andReturn(new Response(200, body: 'code=0&message=OK&transId=AB12-EF34-GH56&redirect=https://payments.comgate.cz/pay/AB12-EF34-GH56'));

		$result = (new Comgate\Client(new Comgate\Config('0123', 'my-secret', true), $httpClient))
			->send(new Comgate\Request\CreateRequest($this->getPaymentDTO()));

		Assert::same('AB12-EF34-GH56', $result->transId);
		Assert::same('https://payments.comgate.cz/pay/AB12-EF34-GH56', $result->redirect);
		Assert::null($result->applepay);
		Assert::null($result->applepayMessage);
	}

	public function testSendThrowsExceptionOnUnauthorized(): void{
		$httpClient = \Mockery::mock(Comgate\Http\Client::class);
		$httpClient->shouldReceive('send')
			->once()
			->andReturn(new Response(200, body: 'code=1400&message=Unauthorized+access%21'));

		Assert::exception(
			fn() => (new Comgate\Client(new Comgate\Config('0123', 'bad-secret', false), $httpClient))
				->send(new Comgate\Request\StatusRequest('ABC-123')),
			Comgate\Exception\ApiException::class,
			'Unauthorized access!'
		);
	}

}

(new ClientTest)->run();
