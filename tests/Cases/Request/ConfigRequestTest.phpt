<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\ConfigRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class ConfigRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new ConfigRequest(gateway_color_page: '#C2E7FF');

		Assert::false($request->isTestable());
		Assert::same('config', $request->getUrn());
		Assert::same(['gateway_color_page' => '#C2E7FF'], $request->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: 'code=0&message=OK&merchant=123123&secret=secret&gateway_logo=&gateway_background=&gateway_color_page=%23C2E7FF&gateway_color_header=&gateway_signature=&url_paid=&url_cancelled=&url_pending=&url_push=&ip_addresses=&active=');
		$request = new ConfigRequest(gateway_color_page: '#C2E7FF');
		$result = $request->createResponse($response);

		Assert::type(\Znojil\Comgate\DTO\ConfigDTO::class, $result);
		Assert::same([
			'merchant' => '123123',
			'secret' => 'secret',
			'gateway_logo' => null,
			'gateway_background' => null,
			'gateway_color_page' => '#C2E7FF',
			'gateway_color_header' => null,
			'gateway_signature' => null,
			'url_paid' => null,
			'url_cancelled' => null,
			'url_pending' => null,
			'url_push' => null,
			'ip_addresses' => null,
			'active' => null
		], get_object_vars($result));
	}

	public function testCreateResponseActive(): void{
		$request = new ConfigRequest;

		// query-string response contains booleans as 'true'/'false' strings
		foreach(['true' => true, 'false' => false] as $value => $expected){
			$response = new \Znojil\Http\Message\Response(200, body: 'code=0&message=OK&merchant=123123&secret=secret&gateway_logo=&gateway_background=&gateway_color_page=&gateway_color_header=&gateway_signature=&url_paid=&url_cancelled=&url_pending=&url_push=&ip_addresses=&active=' . $value);

			Assert::same($expected, $request->createResponse($response)->active);
		}
	}

}

(new ConfigRequestTest)->run();
