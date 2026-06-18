<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO\CsvFileDTO;

/**
 * @extends BaseRequest<CsvFileDTO>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-csvsingletransfer
 */
final class CsvSingleTransferRequest extends BaseRequest{

	public function __construct(
		private readonly int $transferId
	){}

	public function getUrn(): string{
		return 'csvSingleTransfer';
	}

	public function getData(): array{
		return $this->buildData([
			'transferId' => $this->transferId,
			'download' => false
		]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): CsvFileDTO{
		/** @var array<string, string> */
		$data = $this->parseJsonResponseBody($response->getBody());

		return new CsvFileDTO(
			$data['nazev'],
			$data['csv']
		);
	}

}
