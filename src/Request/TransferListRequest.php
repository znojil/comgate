<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO\TransferDTO;

/**
 * @extends BaseRequest<list<TransferDTO>>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-transferlist
 */
final class TransferListRequest extends BaseRequest{

	private readonly string $date;

	public function __construct(
		string|\DateTimeInterface $date
	){
		$this->date = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;
	}

	public function getUrn(): string{
		return 'transferList';
	}

	public function getData(): array{
		return $this->buildData(['date' => $this->date]);
	}

	/**
	 * @return list<TransferDTO>
	 */
	public function createResponse(\Psr\Http\Message\ResponseInterface $response): array{
		/** @var list<array<string, string>> */
		$data = $this->parseJsonResponseBody($response->getBody());

		$tz = new \DateTimeZone('Europe/Prague');

		return array_map(
			fn(array $v): TransferDTO => new TransferDTO(
				(int) $v['transferId'],
				new \DateTimeImmutable($v['transferDate'], $tz),
				$v['accountCounterparty'],
				$v['accountOutgoing'],
				$v['variableSymbol']
			),
			$data
		);
	}

}
