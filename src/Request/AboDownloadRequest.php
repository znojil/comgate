<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO\ZipFileDTO;
use Znojil\Comgate\Enum;
use Znojil\Comgate\Internal;

/**
 * @extends BaseRequest<ZipFileDTO>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-abodownload
 */
final class AboDownloadRequest extends BaseRequest{

	private readonly string $date;

	private readonly ?string $type;

	private readonly ?string $encoding;

	public function __construct(
		string|\DateTimeInterface $date,
		string|Enum\AboType|null $type = null,
		string|Enum\CharacterEncoding|null $encoding = null
	){
		$this->date = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;
		$this->type = Internal\Enum::toStringValue($type);
		$this->encoding = Internal\Enum::toStringValue($encoding);
	}

	public function getUrn(): string{
		return 'aboDownload';
	}

	public function getData(): array{
		return $this->buildData([
			'date' => $this->date,
			'type' => $this->type,
			'encoding' => $this->encoding
		]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): ZipFileDTO{
		if(!$response->hasHeader('Content-Disposition')){
			$this->parseQueryStringResponseBody($response->getBody()); // throws ApiException with error message from response body
		}

		return new ZipFileDTO(
			Internal\Http::getFilenameFromHeader($response->getHeaderLine('Content-Disposition')) ?? "statement-abo-$this->date.zip",
			base64_encode((string) $response->getBody())
		);
	}

}
