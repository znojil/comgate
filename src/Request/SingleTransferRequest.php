<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO\SingleTransferDTO;

/**
 * @extends BaseRequest<list<SingleTransferDTO>>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-singletransfer
 */
final class SingleTransferRequest extends BaseRequest{

	public function __construct(
		private readonly int $transferId
	){}

	public function getUrn(): string{
		return 'singleTransfer';
	}

	public function getData(): array{
		return $this->buildData(['transferId' => $this->transferId]);
	}

	/**
	 * @return list<SingleTransferDTO>
	 */
	public function createResponse(\Psr\Http\Message\ResponseInterface $response): array{
		/** @var list<array<string, string>> */
		$data = $this->parseJsonResponseBody($response->getBody());

		$tz = new \DateTimeZone('Europe/Prague');

		return array_map(
			fn(array $v): SingleTransferDTO => new SingleTransferDTO(
				(int) $v['typ'],
				$v['Merchant'],
				isset($v['Datum založení']) ? new \DateTimeImmutable($v['Datum založení'], $tz) : null,
				isset($v['Datum zaplacení']) ? new \DateTimeImmutable($v['Datum zaplacení'], $tz) : null,
				isset($v['Datum převodu']) ? new \DateTimeImmutable($v['Datum převodu'], $tz) : null,
				$v['Měsíc fakturace'] ?? null,
				$v['ID ComGate'] ?? null,
				$v['Metoda'] ?? null,
				$v['Produkt'] ?? null,
				$v['Popis'] ?? null,
				$v['E-mail plátce'] ?? null,
				$v['Variabilní symbol plátce'] ?? null,
				$v['Variabilní symbol převodu'] ?? null,
				$v['ID od klienta'] ?? null,
				\Znojil\Comgate\Enum\Currency::from($v['Měna']),
				$v['Potvrzená částka'],
				$v['Převedená částka'],
				$v['Poplatek celkem'],
				$v['Poplatek mezibankovní'] ?? null,
				$v['Poplatek asociace'] ?? null,
				$v['Poplatek zpracovatel'] ?? null,
				$v['Typ karty'] ?? null
			),
			$data
		);
	}

}
