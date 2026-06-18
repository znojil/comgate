<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO\ZipFileDTO;

/**
 * @extends BaseRequest<ZipFileDTO>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-csvdownload
 */
final class CsvDownloadRequest extends BaseRequest{

	private readonly string $date;

	public function __construct(
		string|\DateTimeInterface $date
	){
		$this->date = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;
	}

	public function getUrn(): string{
		return 'csvDownload';
	}

	public function getData(): array{
		return $this->buildData(['date' => $this->date]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): ZipFileDTO{
		if(!$response->hasHeader('Content-Disposition')){
			$this->parseQueryStringResponseBody($response->getBody()); // throws ApiException with error message from response body
		}

		return new ZipFileDTO(
			\Znojil\Comgate\Internal\Http::getFilenameFromHeader($response->getHeaderLine('Content-Disposition')) ?? "statement-csv-$this->date.zip",
			base64_encode((string) $response->getBody())
		);
	}

}
