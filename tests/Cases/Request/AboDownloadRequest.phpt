<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Request;

use Tester\Assert;
use Znojil\Comgate\Enum;
use Znojil\Comgate\Request\AboDownloadRequest;
use Znojil\Http\Message\Response;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class AboDownloadRequestTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$request = new AboDownloadRequest(new \DateTimeImmutable('2020-10-06'), Enum\AboType::V2, Enum\CharacterEncoding::Windows1250);
		Assert::same('aboDownload', $request->getUrn());
		Assert::same([
			'date' => '2020-10-06',
			'type' => 'v2',
			'encoding' => 'win1250'
		], $request->getData());

		// string properties
		Assert::same([
			'date' => '2020-10-06',
			'type' => 'v1',
			'encoding' => 'utf8'
		], (new AboDownloadRequest('2020-10-06', 'v1', 'utf8'))->getData());

		// default properties
		Assert::same(['date' => '2020-10-06'], (new AboDownloadRequest('2020-10-06'))->getData());
	}

	public function testCreateResponse(): void{
		$content = (string) file_get_contents(__DIR__ . '/../../Fixtures/data/vypis-abo-2020-10-06.zip');
		$response = new Response(200, [
			'Content-Disposition' => 'attachment; filename="vypis-abo-2020-10-06.zip"'
		], $content);
		$request = new AboDownloadRequest('2020-10-06', Enum\AboType::V2);
		$result = $request->createResponse($response);

		Assert::type(\Znojil\Comgate\DTO\ZipFileDTO::class, $result);
		Assert::same('vypis-abo-2020-10-06.zip', $result->name);
		Assert::same(base64_encode($content), $result->content);
		Assert::same($content, $result->getDecodedContent());
	}

	public function testCreateResponseThrowsApiExceptionOnError(): void{
		$request = new AboDownloadRequest('2020-10-06', encoding: 'utf');

		Assert::exception(
			fn() => $request->createResponse(new Response(200, body: 'code=1400&message=Invalid+parameter+value+%5Bencoding%5D+%3D+%5Butf%5D%21+')),
			\Znojil\Comgate\Exception\ApiException::class,
			'Invalid parameter value [encoding] = [utf]!',
			1400
		);
	}

}

(new AboDownloadRequestTest)->run();
