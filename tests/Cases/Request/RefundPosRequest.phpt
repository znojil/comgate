<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\RefundPosRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class RefundPosRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new RefundPosRequest('7654321', 1099, new \DateTimeImmutable('2020-10-06'));
		Assert::false($request->isTestable());
		Assert::same('refundPos', $request->getUrn());
		Assert::same([
			'vs' => '7654321',
			'amount' => 1099,
			'date' => '2020-10-06'
		], $request->getData());

		// string properties
		Assert::same([
			'vs' => '7654321',
			'amount' => 1099,
			'date' => '2020-10-06'
		], (new RefundPosRequest('7654321', 1099, '2020-10-06'))->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: 'code=0&message=OK');
		$request = new RefundPosRequest('7654321', 1099, new \DateTimeImmutable('2020-10-06'));
		$result = $request->createResponse($response);

		Assert::true($result);
	}

}

(new RefundPosRequestTest)->run();
