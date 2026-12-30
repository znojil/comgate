<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\CsvSingleTransferRequest;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class CsvSingleTransferRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new CsvSingleTransferRequest(123456);
		Assert::same('csvSingleTransfer', $request->getUrn());
		Assert::same([
			'transferId' => 123456,
			'download' => 'false'
		], $request->getData());
	}

	public function testCreateResponse(): void{
		$response = new \Znojil\Http\Message\Response(200, body: '{"nazev": "vypis-YYYY-MM-DD.csv", "csv": "Q1NWIGZpbGUgY29udGVudA=="}');
		$request = new CsvSingleTransferRequest(666);
		$result = $request->createResponse($response);

		Assert::type(\Znojil\Comgate\DTO\CsvFileDTO::class, $result);
		Assert::same('vypis-YYYY-MM-DD.csv', $result->name);
		Assert::same('Q1NWIGZpbGUgY29udGVudA==', $result->content);
		Assert::same('CSV file content', $result->getDecodedContent());
	}

}

(new CsvSingleTransferRequestTest)->run();
