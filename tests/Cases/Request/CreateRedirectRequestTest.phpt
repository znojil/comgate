<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\CreateRedirectRequest;
use Znojil\Http\Message\Response;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class CreateRedirectRequestTest extends \Tester\TestCase{

	use \Znojil\Comgate\Tests\Fixtures\PaymentDTOGetter;

	public function testConfiguration(): void{
		$request = new CreateRedirectRequest($this->getPaymentDTO());

		Assert::same('create', $request->getUrn());
		Assert::same([CURLOPT_FOLLOWLOCATION => false], $request->getHttpClientOptions());
		Assert::true($request->isSuccessfulResponse(200));
		Assert::true($request->isSuccessfulResponse(302));
		Assert::false($request->isSuccessfulResponse(400));
		Assert::same([
			'prepareOnly' => 'false',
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
		$response = new Response(200, ['Location' => 'https://payments.comgate.cz/pay/AB12-EF34-GH56']);
		$request = new CreateRedirectRequest($this->getPaymentDTO());
		$result = $request->createResponse($response);

		Assert::same('https://payments.comgate.cz/pay/AB12-EF34-GH56', $result);
	}

}

(new CreateRedirectRequestTest)->run();
