<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Exception\ApiException;
use Znojil\Comgate\Tests\Fixtures\TestableBaseRequest;
use Znojil\Http\Message\Response;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class BaseRequestTest extends \Tester\TestCase{

	public function testDefaults(): void{
		$request = new TestableBaseRequest;

		Assert::true($request->isTestable());
		Assert::same('POST', $request->getMethod());
		Assert::same(['Content-Type' => 'application/x-www-form-urlencoded'], $request->getHeaders());
		Assert::same([], $request->getHttpClientOptions());
	}

	public function testIsSuccessfulResponse(): void{
		$request = new TestableBaseRequest;

		Assert::true($request->isSuccessfulResponse(200));
		Assert::true($request->isSuccessfulResponse(299));
		Assert::false($request->isSuccessfulResponse(199));
		Assert::false($request->isSuccessfulResponse(300));
	}

	public function testBuildData(): void{
		Assert::same([
			'boolTrue' => 'true',
			'boolFalse' => 'false',
			'boolString' => 'true',
			'string' => 'String',
			'int' => 123,
			'float' => 123.45
		], (new TestableBaseRequest)->getData());
	}

	public function testParseJsonResponseBody(): void{
		$request = new TestableBaseRequest;

		// valid
		Assert::same(['key' => 'value'], $request->parseJsonResponseBody((new Response(body: '{"key":"value"}'))->getBody()));
		// errors
		Assert::same(['error' => null], $request->parseJsonResponseBody((new Response(body: '{"error":null}'))->getBody()));

		// flat format
		/** @var ApiException */
		$e = Assert::exception(function() use ($request): void{
			$request->parseJsonResponseBody((new Response(body: '{"code":1400,"message":"Error message."}'))->getBody());
		}, ApiException::class, 'Error message.', 1400);
		Assert::same('{"code":1400,"message":"Error message."}', $e->responseBody);
		// nested format
		/** @var ApiException */
		$e = Assert::exception(function() use ($request): void{
			$request->parseJsonResponseBody((new Response(body: '{"error":{"code":1400,"message":"Error message."}}'))->getBody());
		}, ApiException::class, 'Error message.', 1400);
		Assert::same('{"error":{"code":1400,"message":"Error message."}}', $e->responseBody);
		// default message and code
		Assert::exception(function() use ($request): void{
			$request->parseJsonResponseBody((new Response(body: '{"error":[]}'))->getBody());
		}, ApiException::class, 'Unknown error.', 0);

		// invalid JSON
		/** @var \Znojil\Comgate\Exception\JsonResponseException */
		$e = Assert::exception(function() use ($request): void{
			$request->parseJsonResponseBody((new Response(body: '{"Invalid JSON"}'))->getBody());
		}, \Znojil\Comgate\Exception\JsonResponseException::class, 'Syntax error', \JSON_ERROR_SYNTAX);
		Assert::same('{"Invalid JSON"}', $e->responseBody);
		// valid JSON, but not an object or array
		/** @var \Znojil\Comgate\Exception\JsonResponseException */
		$e = Assert::exception(function() use ($request): void{
			$request->parseJsonResponseBody((new Response(body: '"maintenance"'))->getBody());
		}, \Znojil\Comgate\Exception\JsonResponseException::class, 'Expected JSON object or array in response body.', 0);
		Assert::same('"maintenance"', $e->responseBody);
	}

	public function testParseQueryStringResponseBody(): void{
		$request = new TestableBaseRequest;

		Assert::same([
			'key' => 'value',
			'array' => ['1', '2']
		], $request->parseQueryStringResponseBody((new Response(body: 'key=value&array[]=1&array[]=2'))->getBody()));
		Assert::same(['code' => '0', 'message' => 'OK'], $request->parseQueryStringResponseBody((new Response(body: 'code=0&message=OK'))->getBody()));

		// errors
		/** @var ApiException */
		$e = Assert::exception(function() use ($request): void{
			$request->parseQueryStringResponseBody((new Response(body: 'code=1400&message=Error message.'))->getBody());
		}, ApiException::class, 'Error message.', 1400);
		Assert::same('code=1400&message=Error message.', $e->responseBody);
		// default message
		Assert::exception(function() use ($request): void{
			$request->parseQueryStringResponseBody((new Response(body: 'code=1400'))->getBody());
		}, ApiException::class, 'Unknown error.', 1400);
	}

}

(new BaseRequestTest)->run();
