<?php
declare(strict_types=1);

namespace Znojil\Comgate\DTO;

final readonly class TransferDTO{

	public function __construct(
		public int $transferId,
		public \DateTimeInterface $transferDate,
		public string $accountCounterparty,
		public string $accountOutgoing,
		public string $variableSymbol
	){}

}
