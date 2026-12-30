<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\ServerRequest;

use Tester\Assert;
use Znojil\Comgate\ServerRequest\PaymentStatusServerRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class PaymentStatusServerRequestTest extends \Tester\TestCase{

	use \Znojil\Comgate\Tests\Fixtures\ServerRequestMocker;

	public function testToRequest(): void{
		$result = (new PaymentStatusServerRequest)
			->toRequest($this->mockServerRequest(['merchant' => '0123', 'secret' => 'my-secret', 'transId' => 'AB12-CD34-EF56']));
		Assert::type(\Znojil\Comgate\Request\StatusRequest::class, $result);
		Assert::same(['transId' => 'AB12-CD34-EF56'], $result->getData());

		// missing or invalid transId
		foreach([
			['merchant' => '0123', 'secret' => 'my-secret'], // missing
			['merchant' => '0123', 'secret' => 'my-secret', 'transId' => ''], // empty
			['merchant' => '0123', 'secret' => 'my-secret', 'transId' => ['AB12-CD34-EF56']], // not a string
			(object) ['transId' => 'AB12-CD34-EF56'] // body not an array
		] as $body){
			Assert::exception(
				fn() => (new PaymentStatusServerRequest)->toRequest($this->mockServerRequest($body)),
				\Znojil\Comgate\Exception\InvalidArgumentException::class,
				'Missing or invalid transaction ID.'
			);
		}
	}

}

(new PaymentStatusServerRequestTest)->run();
