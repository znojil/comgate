<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Enum;
use Znojil\Comgate\Request\MethodsRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class MethodsRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new MethodsRequest(
			Enum\Lang::Czech,
			Enum\Currency::Czk,
			Enum\Country::Czechia,
			1099,
			true,
			false,
			true,
			'1d',
			false,
			'MyApp/1.0',
			true,
			false
		);
		Assert::false($request->isTestable());
		Assert::same('methods', $request->getUrn());
		Assert::same([
			'type' => 'json',
			'lang' => 'cs',
			'curr' => 'CZK',
			'country' => 'CZ',
			'price' => 1099,
			'initRecurring' => 'true',
			'verification' => 'false',
			'preauth' => 'true',
			'expirationTime' => '1d',
			'embedded' => 'false',
			'userAgent' => 'MyApp/1.0',
			'chargeUnregulatedCardFees' => 'true',
			'enableApplePayGooglePay' => 'false'
		], $request->getData());

		// string properties
		Assert::same([
			'type' => 'json',
			'lang' => 'en',
			'curr' => 'EUR',
			'country' => 'US'
		], (new MethodsRequest('en', 'EUR', 'US'))->getData());

		// default properties
		Assert::same(['type' => 'json'], (new MethodsRequest)->getData());
	}

	public function testCreateResponse(): void{
		$methods = [
			'methods' => [[
				'id' => 'CARD_CZ_COMGATE',
				'group' => 'CARD',
				'groupLabel' => 'Platba kartou',
				'name' => 'Platební karta',
				'name_short' => 'Platební karta',
				'description' => 'On-line platba platební kartou',
				'logo' => 'https://payments.comgate.cz/assets/images/logos/CARD_CZ_COMGATE.png?v=2.1',
				'logo_120c' => 'https://payments.comgate.cz/assets/images/logos/c120/CARD_CZ_COMGATE.png?v=2.1',
				'logo_240' => 'https://payments.comgate.cz/assets/images/logos/w240/CARD_CZ_COMGATE.png?v=2.1',
				'logo_240c' => 'https://payments.comgate.cz/assets/images/logos/c240/CARD_CZ_COMGATE.png?v=2.1',
				'logo_150s' => 'https://payments.comgate.cz/assets/images/logos/c150/CARD_CZ_COMGATE.png?v=2.1',
				'logo_100s' => 'https://payments.comgate.cz/assets/images/logos/c100/CARD_CZ_COMGATE.png?v=2.1'
			]]
		];

		$response = new \Znojil\Http\Message\Response(200, body: json_encode($methods));
		$request = new MethodsRequest;
		$result = $request->createResponse($response);

		Assert::type('list', $result);
		Assert::count(1, $result);
		Assert::type(\Znojil\Comgate\DTO\MethodDTO::class, $result[0]);

		Assert::same([
			'id' => $methods['methods'][0]['id'],
			'group' => $methods['methods'][0]['group'],
			'groupLabel' => $methods['methods'][0]['groupLabel'],
			'name' => $methods['methods'][0]['name'],
			'nameShort' => $methods['methods'][0]['name_short'],
			'description' => $methods['methods'][0]['description'],
			'logo' => $methods['methods'][0]['logo'],
			'logo120c' => $methods['methods'][0]['logo_120c'],
			'logo240' => $methods['methods'][0]['logo_240'],
			'logo240c' => $methods['methods'][0]['logo_240c'],
			'logo150s' => $methods['methods'][0]['logo_150s'],
			'logo100s' => $methods['methods'][0]['logo_100s']
		], get_object_vars($result[0]));
	}

}

(new MethodsRequestTest)->run();
