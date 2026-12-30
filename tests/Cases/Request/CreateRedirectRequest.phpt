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
		Assert::same(['followRedirects' => false], $request->getHttpClientOptions());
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

	public function testCreateResponseThrowsApiExceptionOnError(): void{
		$request = new CreateRedirectRequest($this->getPaymentDTO());

		Assert::exception(
			fn() => $request->createResponse(new Response(200, body: 'code=1400&message=Invalid+parameter+value+%5Bprice%5D+%3D+%5B0%5D%21')),
			\Znojil\Comgate\Exception\ApiException::class,
			'Invalid parameter value [price] = [0]!',
			1400
		);
	}

	public function testCreateResponseThrowsWithoutLocation(): void{
		$request = new CreateRedirectRequest($this->getPaymentDTO());

		/** @var \Znojil\Comgate\Exception\UnexpectedResponseException */
		$e = Assert::exception(
			fn() => $request->createResponse(new Response(200, body: '<html>Error</html>')),
			\Znojil\Comgate\Exception\UnexpectedResponseException::class,
			'Missing Location header in response.',
			0
		);
		Assert::same('<html>Error</html>', $e->responseBody);
	}

}

(new CreateRedirectRequestTest)->run();
