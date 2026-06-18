<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\CancelRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class CancelRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new CancelRequest('AB12-CD34-EF56');

		Assert::false($request->isTestable());
		Assert::same('cancel', $request->getUrn());
		Assert::same(['transId' => 'AB12-CD34-EF56'], $request->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: 'code=0&message=OK');
		$request = new CancelRequest('AB12-CD34-EF56');
		$result = $request->createResponse($response);

		Assert::true($result);
	}

}

(new CancelRequestTest)->run();
