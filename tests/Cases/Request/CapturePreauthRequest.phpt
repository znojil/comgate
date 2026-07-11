<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\CapturePreauthRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class CapturePreauthRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new CapturePreauthRequest('AB12-CD34-EF56', 10000);

		Assert::false($request->isTestable());
		Assert::same('capturePreauth', $request->getUrn());
		Assert::same([
			'transId' => 'AB12-CD34-EF56',
			'amount' => 10000
		], $request->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: 'code=0&message=OK');
		$request = new CapturePreauthRequest('AB12-CD34-EF56', 10000);
		$result = $request->createResponse($response);

		Assert::true($result);
	}

}

(new CapturePreauthRequestTest)->run();
