<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\CreateRequest;
use Znojil\Http\Message\Response;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class CreateRequestTest extends \Tester\TestCase{

	use \Znojil\Comgate\Tests\Fixtures\PaymentDTOGetter;

	public function testConfiguration(): void{
		$request = new CreateRequest($this->getPaymentDTO());

		Assert::same('create', $request->getUrn());
		Assert::same([
			'prepareOnly' => 'true',
			'curr' => 'CZK',
			'price' => 10000,
			'label' => 'Test',
			'refId' => 'ref-1',
			'fullName' => 'John Doe',
			'method' => 'ALL',
			'email' => 'mail@example.com'
		], $request->getData());
	}

	public function testCreateResponse(): void{
		$response = new Response(200, body: 'code=0&message=OK&transId=AB12-EF34-GH56&redirect=https://payments.comgate.cz/pay/AB12-EF34-GH56');
		$request = new CreateRequest($this->getPaymentDTO());
		$result = $request->createResponse($response);

		Assert::same('AB12-EF34-GH56', $result->transId);
		Assert::same('https://payments.comgate.cz/pay/AB12-EF34-GH56', $result->redirect);
		Assert::null($result->applepay);
		Assert::null($result->applepayMessage);
	}

}

(new CreateRequestTest)->run();
