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

		// missing transId
		Assert::exception(
			fn() => (new PaymentStatusServerRequest)
				->toRequest($this->mockServerRequest(['merchant' => '0123', 'secret' => 'my-secret'])),
			\Znojil\Comgate\Exception\InvalidArgumentException::class,
			'Missing transaction ID.'
		);
	}

}

(new PaymentStatusServerRequestTest)->run();
