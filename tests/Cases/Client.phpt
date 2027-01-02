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

	use Comgate\Tests\Fixtures\PaymentDTOGetter;
	use Comgate\Tests\Fixtures\ServerRequestMocker;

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
						&& (array_key_exists('type', $data) && $data['type'] === 'json')
						&& (array_key_exists('lang', $data) && $data['lang'] === 'cs')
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

	public function testSendThrows(): void{
		// response code mapping
		foreach([
			[199, Comgate\Exception\ResponseException::class],
			[302, Comgate\Exception\ResponseException::class],
			[400, Comgate\Exception\ClientException::class],
			[499, Comgate\Exception\ClientException::class],
			[500, Comgate\Exception\ServerException::class],
			[503, Comgate\Exception\ServerException::class]
		] as [$statusCode, $exception]){
			Assert::exception(
				fn() => $this->getClient(new Response($statusCode))
					->send(new Comgate\Request\StatusRequest('AB12-CD34-EF56')),
				$exception,
				code: $statusCode
			);
		}

		// the raw body is kept
		/** @var Comgate\Exception\ServerException */
		$e = Assert::exception(
			fn() => $this->getClient(new Response(502, body: '<html>Bad Gateway</html>'))
				->send(new Comgate\Request\StatusRequest('AB12-CD34-EF56')),
			Comgate\Exception\ServerException::class,
			"Request failed. Result:\n<html>Bad Gateway</html>",
			502
		);
		Assert::same('<html>Bad Gateway</html>', $e->responseBody);
	}

	public function testSendThrowsUnexpectedResponseException(): void{
		// the body does not match the expected shape, the original error is kept as previous
		foreach([
			[
				new Comgate\Request\StatusRequest('AB12-CD34-EF56'),
				'code=0&message=OK&merchant=0123&test=false&price=10000&curr=XYZ&label=Label&refId=ref&email=mail%40example.com&transId=AB12-CD34-EF56&secret=my-secret&status=PAID', // unknown currency
				\ValueError::class
			],
			[
				new Comgate\Request\TransferListRequest('2020-10-06'),
				'[{"transferId":1,"transferDate":"2020-10-06","accountCounterparty":"0/0000","accountOutgoing":"1/0000","variableSymbol":123}]', // mistyped field
				\TypeError::class
			],
			[
				new Comgate\Request\TransferListRequest('2020-10-06'),
				'[{"transferId":1,"transferDate":"not a date","accountCounterparty":"0/0000","accountOutgoing":"1/0000","variableSymbol":"0123456789"}]', // invalid date
				\Exception::class
			],
			[
				new Comgate\Tests\Fixtures\TestableBaseRequest,
				'code=0&message=OK',
				Comgate\Exception\InvalidArgumentException::class // exception of the library that does not carry the response
			]
		] as [$request, $body, $previous]){
			/** @var Comgate\Exception\UnexpectedResponseException */
			$e = Assert::exception(
				fn() => $this->getClient(new Response(body: $body))->send($request),
				Comgate\Exception\UnexpectedResponseException::class
			);
			Assert::type($previous, $e->getPrevious());
			Assert::same($body, $e->responseBody);
		}

		// exceptions that already carry the response are not wrapped
		Assert::exception(
			fn() => $this->getClient(new Response(body: 'non-JSON'))
				->send(new Comgate\Request\TransferListRequest('2020-10-06')),
			Comgate\Exception\JsonResponseException::class,
			'Syntax error'
		);
	}

	public function testAccept(): void{
		$httpClient = \Mockery::mock(Comgate\Http\Client::class);
		$httpClient->shouldReceive('send')
			->once()
			->andReturn(new Response(200, body: 'test=false&price=10000&curr=CZK&label=Order+%231234&refId=order-1234&email=john%40example.com&transId=AB12-CD34-EF56&status=PAID&merchant=0123&secret=my-secret'));

		$result = (new Comgate\Client(new Comgate\Config('0123', 'my-secret', false), $httpClient))
			->accept(
				new Comgate\ServerRequest\PaymentStatusServerRequest,
				$this->mockServerRequest(['merchant' => '0123', 'secret' => 'my-secret', 'transId' => 'AB12-CD34-EF56'])
			);

		Assert::type(Comgate\DTO\PaymentStatusDTO::class, $result);
		Assert::same('AB12-CD34-EF56', $result->transId);
	}

	public function testAcceptBodyNotArray(): void{
		Assert::exception(
			fn() => (new Comgate\Client(new Comgate\Config('0123', 'my-secret', false)))
				->accept(
					new Comgate\ServerRequest\PaymentStatusServerRequest,
					$this->mockServerRequest(null)
				),
			Comgate\Exception\InvalidArgumentException::class,
			'Invalid authentication credentials.'
		);
	}

	public function testAcceptInvalidCredentials(): void{
		Assert::exception(
			fn() => (new Comgate\Client(new Comgate\Config('0123', 'my-secret', false)))
				->accept(
					new Comgate\ServerRequest\PaymentStatusServerRequest,
					$this->mockServerRequest(['merchant' => 'wrong', 'secret' => 'wrong', 'transId' => 'AB12-CD34-EF56'])
				),
			Comgate\Exception\InvalidArgumentException::class,
			'Invalid authentication credentials.'
		);
	}

	private function getClient(Response $response): Comgate\Client{
		$httpClient = \Mockery::mock(Comgate\Http\Client::class);
		$httpClient->shouldReceive('send')
			->once()
			->andReturn($response);

		return new Comgate\Client(new Comgate\Config('0123', 'my-secret', false), $httpClient);
	}

}

(new ClientTest)->run();
