<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\RefundRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class RefundRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new RefundRequest('AB12-CD34-EF56', 1099, '202000001');
		Assert::same('refund', $request->getUrn());
		Assert::same([
			'transId' => 'AB12-CD34-EF56',
			'amount' => 1099,
			'refId' => '202000001'
		], $request->getData());

		// string properties
		Assert::same([
			'transId' => 'AB12-CD34-EF56',
			'amount' => 1099
		], (new RefundRequest('AB12-CD34-EF56', 1099))->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: 'code=0&message=OK');
		$request = new RefundRequest('AB12-CD34-EF56', 1099);
		$result = $request->createResponse($response);

		Assert::true($result);
	}

}

(new RefundRequestTest)->run();
