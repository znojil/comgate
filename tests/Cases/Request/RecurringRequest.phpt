<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Enum\Currency;
use Znojil\Comgate\Request\RecurringRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class RecurringRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new RecurringRequest(1099, Currency::Czk, 'Test product', '2010102600', 'AB12-CD34-EF56', 'main', 'John Doe');
		Assert::same('recurring', $request->getUrn());
		Assert::same([
			'price' => 1099,
			'curr' => 'CZK',
			'label' => 'Test product',
			'refId' => '2010102600',
			'initRecurringId' => 'AB12-CD34-EF56',
			'account' => 'main',
			'name' => 'John Doe'
		], $request->getData());

		// string & default properties
		Assert::same([
			'price' => 1099,
			'curr' => 'EUR',
			'label' => 'Test product',
			'refId' => '2010102600',
			'initRecurringId' => 'AB12-CD34-EF56'
		], (new RecurringRequest(1099, 'EUR', 'Test product', '2010102600', 'AB12-CD34-EF56'))->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: 'code=0&message=OK&transId=CD34-GH56-CH78');
		$request = new RecurringRequest(1099, Currency::Czk, 'Test product', '2010102600', 'AB12-CD34-EF56');
		$result = $request->createResponse($response);

		Assert::same('CD34-GH56-CH78', $result);
	}

}

(new RecurringRequestTest)->run();
