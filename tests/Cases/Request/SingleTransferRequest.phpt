<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\SingleTransferRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class SingleTransferRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new SingleTransferRequest(1234567);

		Assert::same('singleTransfer', $request->getUrn());
		Assert::same(['transferId' => 1234567], $request->getData());
	}

	public function testCreateResponse(): void{
		$transfers = [
			[
				'typ' => 1,
				'Merchant' => '123456',
				'Datum založení' => '2018-12-02 19:45:00',
				'Datum zaplacení' => '2018-12-02 19:47:00',
				'Datum převodu' => '2018-12-04',
				'Měsíc fakturace' => '201812',
				'ID ComGate' => 'MQIO-9M3W-MVQN',
				'Metoda' => 'Platba kartou',
				'Produkt' => null,
				'Popis' => 'Order',
				'E-mail plátce' => 'vvvv.xxxxx@seznam.cz',
				'Variabilní symbol plátce' => '155546495',
				'Variabilní symbol převodu' => '156582005',
				'ID od klienta' => '1513339518',
				'Měna' => 'CZK',
				'Potvrzená částka' => '60',
				'Převedená částka' => '58,58',
				'Poplatek celkem' => '1,42',
				'Poplatek mezibankovní' => '1,07',
				'Poplatek asociace' => '1,07',
				'Poplatek zpracovatel' => '-0,72',
				'Typ karty' => 'EU_UNREGULATED'
			],
			[
				'typ' => 5,
				'Merchant' => '-',
				'Datum založení' => null,
				'Datum zaplacení' => null,
				'Datum převodu' => '2026-06-08',
				'Měsíc fakturace' => null,
				'ID ComGate' => null,
				'Metoda' => null,
				'Produkt' => 'suma',
				'Popis' => '-',
				'E-mail plátce' => '-',
				'Variabilní symbol plátce' => '-',
				'Variabilní symbol převodu' => '156582005',
				'ID od klienta' => '-',
				'Měna' => 'CZK',
				'Potvrzená částka' => '60',
				'Převedená částka' => '58,58',
				'Poplatek celkem' => '1,42',
				'Poplatek mezibankovní' => '1,07',
				'Poplatek asociace' => '1,07',
				'Poplatek zpracovatel' => '-0,72',
				'Typ karty' => null
			]
		];

		$response = new \Znojil\Http\Message\Response(200, body: json_encode($transfers));
		$request = new SingleTransferRequest(1234567);
		$result = $request->createResponse($response);

		Assert::type('list', $result);
		Assert::count(2, $result);
		Assert::type(\Znojil\Comgate\DTO\SingleTransferDTO::class, $result[0]);

		Assert::same(1, $result[0]->type);
		Assert::same('123456', $result[0]->merchant);
		Assert::same('2018-12-02 19:45:00', $result[0]->createdDatetime?->format('Y-m-d H:i:s'));
		Assert::same('2018-12-02 19:47:00', $result[0]->paidDatetime?->format('Y-m-d H:i:s'));
		Assert::same('2018-12-04', $result[0]->transferDate?->format('Y-m-d'));
		Assert::same('201812', $result[0]->billingMonth);
		Assert::same('MQIO-9M3W-MVQN', $result[0]->comgateId);
		Assert::same('Platba kartou', $result[0]->method);
		Assert::null($result[0]->product);
		Assert::same('Order', $result[0]->description);
		Assert::same('vvvv.xxxxx@seznam.cz', $result[0]->payerEmail);
		Assert::same('155546495', $result[0]->payerVariableSymbol);
		Assert::same('156582005', $result[0]->transferVariableSymbol);
		Assert::same('1513339518', $result[0]->clientId);
		Assert::same(\Znojil\Comgate\Enum\Currency::Czk, $result[0]->currency);
		Assert::same('60', $result[0]->confirmedAmount);
		Assert::same('58,58', $result[0]->transferredAmount);
		Assert::same('1,42', $result[0]->totalFee);
		Assert::same('1,07', $result[0]->interbankFee);
		Assert::same('1,07', $result[0]->associationFee);
		Assert::same('-0,72', $result[0]->processorFee);
		Assert::same('EU_UNREGULATED', $result[0]->cardType);

		Assert::null($result[1]->createdDatetime);
		Assert::null($result[1]->paidDatetime);
		Assert::null($result[1]->billingMonth);
		Assert::null($result[1]->comgateId);
		Assert::null($result[1]->method);
		Assert::same('suma', $result[1]->product);
		Assert::null($result[1]->cardType);
	}

}

(new SingleTransferRequestTest)->run();
