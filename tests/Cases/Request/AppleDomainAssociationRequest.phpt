<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\AppleDomainAssociationRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class AppleDomainAssociationRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new AppleDomainAssociationRequest(\Znojil\Comgate\Enum\Currency::Czk);
		Assert::false($request->isTestable());
		Assert::same('appleDomainAssociation', $request->getUrn());
		Assert::same(['currency' => 'CZK'], $request->getData());

		// string properties
		Assert::same(['currency' => 'EUR'], (new AppleDomainAssociationRequest('EUR'))->getData());

		// default properties
		Assert::same([], (new AppleDomainAssociationRequest)->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: 'fileContent=APPLE_DOMAIN_ASSOCIATION_FILE_CONTENT_PLACEHOLDER');
		$request = new AppleDomainAssociationRequest;
		$result = $request->createResponse($response);

		Assert::same('APPLE_DOMAIN_ASSOCIATION_FILE_CONTENT_PLACEHOLDER', $result);
	}

}

(new AppleDomainAssociationRequestTest)->run();
