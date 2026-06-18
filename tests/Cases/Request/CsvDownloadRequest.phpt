<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Request\CsvDownloadRequest;
use Znojil\Http\Message\Response;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class CsvDownloadRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new CsvDownloadRequest(new \DateTimeImmutable('2020-10-06'));
		Assert::same('csvDownload', $request->getUrn());
		Assert::same(['date' => '2020-10-06'], $request->getData());

		// string properties
		Assert::same(['date' => '2020-10-06'], (new CsvDownloadRequest('2020-10-06'))->getData());
	}

	public function testCreateResponse(): void{
		$content = (string) file_get_contents(__DIR__ . '/../../Fixtures/data/vypis-csv-2020-10-06.zip');
		$response = new Response(200, [
			'Content-Disposition' => 'attachment; filename="vypis-csv-2020-10-06.zip"'
		], $content);
		$request = new CsvDownloadRequest('2020-10-06');
		$result = $request->createResponse($response);

		Assert::type(\Znojil\Comgate\DTO\ZipFileDTO::class, $result);
		Assert::same('vypis-csv-2020-10-06.zip', $result->name);
		Assert::same(base64_encode($content), $result->content);
		Assert::same($content, $result->getDecodedContent());
	}

	public function testCreateResponseThrowsApiExceptionOnError(): void{
		$request = new CsvDownloadRequest('9999-10-06');

		Assert::exception(
			fn() => $request->createResponse(new Response(200, body: 'code=1400')),
			\Znojil\Comgate\Exception\ApiException::class,
			code: 1400
		);
	}

}

(new CsvDownloadRequestTest)->run();
