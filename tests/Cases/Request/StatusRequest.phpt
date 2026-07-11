<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Enum;
use Znojil\Comgate\Request\StatusRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class StatusRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new StatusRequest('AB12-CD34-EF56');

		Assert::false($request->isTestable());
		Assert::same('status', $request->getUrn());
		Assert::same(['transId' => 'AB12-CD34-EF56'], $request->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: 'code=0&message=OK&merchant=123456&test=true&price=10000&curr=CZK&label=Label&refId=ref&method=CARD_CZ_COMGATE&email=mail%40example.com&name=&transId=AB12-CD34-EF56&secret=gx4q8OV3TJt6noJnfhjqJKyX3Z6Ych0y&status=CANCELLED&fee=unknown&vs=2010102600&payerAcc=&payerName=John+Doe&paymentErrorReason=ESHOP_CANCELLED');
		$request = new StatusRequest('AB12-CD34-EF56');
		$result = $request->createResponse($response);

		Assert::type(\Znojil\Comgate\DTO\PaymentStatusDTO::class, $result);
		Assert::same([
			'test' => true,
			'price' => 10000,
			'curr' => Enum\Currency::Czk,
			'label' => 'Label',
			'refId' => 'ref',
			'payerId' => null,
			'method' => 'CARD_CZ_COMGATE',
			'account' => null,
			'email' => 'mail@example.com',
			'name' => '',
			'phone' => null,
			'transId' => 'AB12-CD34-EF56',
			'status' => Enum\PaymentStatus::Cancelled,
			'payerName' => 'John Doe',
			'payerAcc' => '',
			'fee' => null,
			'vs' => '2010102600',
			'cardValid' => null,
			'cardNumber' => null,
			'appliedFee' => null,
			'appliedFeeType' => null,
			'paymentErrorReason' => 'ESHOP_CANCELLED',
			'merchant' => '123456',
			'secret' => 'gx4q8OV3TJt6noJnfhjqJKyX3Z6Ych0y'
		], get_object_vars($result));
	}

	public function testCreateResponseWithNumericFee(): void{
		$response = new \Znojil\Http\Message\Response(200, body: 'code=0&message=OK&merchant=123456&test=false&price=10000&curr=CZK&label=Label&refId=ref&email=mail%40example.com&transId=AB12-CD34-EF56&secret=gx4q8OV3TJt6noJnfhjqJKyX3Z6Ych0y&status=PAID&fee=250');
		$request = new StatusRequest('AB12-CD34-EF56');
		$result = $request->createResponse($response);

		Assert::same(250, $result->fee);
	}

}

(new StatusRequestTest)->run();
