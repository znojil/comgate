<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Enum;
use Znojil\Comgate\Request\AboSingleTransferRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class AboSingleTransferRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new AboSingleTransferRequest(123456, Enum\AboType::V2, Enum\CharacterEncoding::Windows1250);
		Assert::same('aboSingleTransfer', $request->getUrn());
		Assert::same([
			'transferId' => 123456,
			'download' => 'false',
			'type' => 'v2',
			'encoding' => 'win1250'
		], $request->getData());

		// string properties
		Assert::same([
			'transferId' => 321,
			'download' => 'false',
			'type' => 'v1',
			'encoding' => 'utf8'
		], (new AboSingleTransferRequest(321, 'v1', 'utf8'))->getData());

		// default properties
		Assert::same(['transferId' => 654, 'download' => 'false'], (new AboSingleTransferRequest(654))->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: '{"nazev": "vypis-YYYY-MM-DD.gpc", "abo": "base64_encoded_abo_file"}');
		$request = new AboSingleTransferRequest(666);
		$result = $request->createResponse($response);

		Assert::type(\Znojil\Comgate\DTO\AboFileDTO::class, $result);
		Assert::same('vypis-YYYY-MM-DD.gpc', $result->name);
		Assert::same('base64_encoded_abo_file', $result->content);
		Assert::same(base64_decode('base64_encoded_abo_file'), $result->getDecodedContent());
	}

}

(new AboSingleTransferRequestTest)->run();
