<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO\AboFileDTO;
use Znojil\Comgate\Enum;
use Znojil\Comgate\Internal;

/**
 * @extends BaseRequest<AboFileDTO>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-abosingletransfer
 */
final class AboSingleTransferRequest extends BaseRequest{

	private readonly ?string $type;

	private readonly ?string $encoding;

	public function __construct(
		private readonly int $transferId,
		string|Enum\AboType|null $type = null,
		string|Enum\CharacterEncoding|null $encoding = null
	){
		$this->type = Internal\Enum::toStringValue($type);
		$this->encoding = Internal\Enum::toStringValue($encoding);
	}

	public function getUrn(): string{
		return 'aboSingleTransfer';
	}

	public function getData(): array{
		return $this->buildData([
			'transferId' => $this->transferId,
			'download' => false,
			'type' => $this->type,
			'encoding' => $this->encoding
		]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): AboFileDTO{
		/** @var array<string, string> */
		$data = $this->parseJsonResponseBody($response->getBody());

		return new AboFileDTO(
			$data['nazev'],
			$data['abo']
		);
	}

}
