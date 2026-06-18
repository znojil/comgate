<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\TransferListRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class TransferListRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new TransferListRequest(new \DateTimeImmutable('2020-10-06'));
		Assert::same('transferList', $request->getUrn());
		Assert::same(['date' => '2020-10-06'], $request->getData());

		// string properties
		Assert::same(['date' => '2020-10-06'], (new TransferListRequest('2020-10-06'))->getData());
	}

	public function testCreateResponse(): void{
		$transfers = [[
			'transferId' => 1,
			'transferDate' => '2020-10-06',
			'accountCounterparty' => '0/0000',
			'accountOutgoing' => '1/0000',
			'variableSymbol' => '0123456789'
		]];

		$response = new \Znojil\Http\Message\Response(200, body: json_encode($transfers));
		$request = new TransferListRequest('2020-10-06');
		$result = $request->createResponse($response);

		Assert::type('list', $result);
		Assert::count(1, $result);
		Assert::type(\Znojil\Comgate\DTO\TransferDTO::class, $result[0]);

		Assert::same(1, $result[0]->transferId);
		Assert::same('2020-10-06 00:00:00', $result[0]->transferDate->format('Y-m-d H:i:s'));
		Assert::same('0/0000', $result[0]->accountCounterparty);
		Assert::same('1/0000', $result[0]->accountOutgoing);
		Assert::same('0123456789', $result[0]->variableSymbol);
	}

}

(new TransferListRequestTest)->run();
