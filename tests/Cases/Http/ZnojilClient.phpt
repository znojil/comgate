<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Http;

use Tester\Assert;
use Znojil\Comgate\Http\ZnojilClient;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class ZnojilClientTest extends \Tester\TestCase{

	protected function tearDown(): void{
		parent::tearDown();
		\Mockery::close();
	}

	public function testTranslatesOptions(): void{
		$response = new \Znojil\Http\Message\Response(200);

		$httpClient = \Mockery::mock(\Znojil\Http\Client::class);
		$httpClient->shouldReceive('sendRequest')
			->once()
			->with(
				\Mockery::any(),
				[CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 5]
			)
			->andReturn($response);

		Assert::same($response, (new ZnojilClient($httpClient))->send(
			'POST',
			'https://payments.comgate.cz/v1.0/create',
			options: [\Znojil\Comgate\Http\Option::FollowRedirects->value => false, CURLOPT_TIMEOUT => 5]
		));
	}

	public function testUnknownStringOptionThrows(): void{
		Assert::exception(
			fn() => (new ZnojilClient(\Mockery::mock(\Znojil\Http\Client::class)))->send('POST', 'https://example.com', options: ['tyop' => true]),
			\Znojil\Comgate\Exception\InvalidArgumentException::class,
			"Unknown HTTP client option 'tyop'."
		);
	}

}

(new ZnojilClientTest)->run();
