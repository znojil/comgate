<?php
declare(strict_types=1);

namespace Znojil\Comgate\DTO;

final readonly class SingleTransferDTO{

	public function __construct(
		public int $type,
		public string $merchant,
		public ?\DateTimeInterface $createdDatetime,
		public ?\DateTimeInterface $paidDatetime,
		public ?\DateTimeInterface $transferDate,
		public ?string $billingMonth,
		public ?string $comgateId,
		public ?string $method,
		public ?string $product,
		public ?string $description,
		public ?string $payerEmail,
		public ?string $payerVariableSymbol,
		public ?string $transferVariableSymbol,
		public ?string $clientId,
		public \Znojil\Comgate\Enum\Currency $currency,
		public string $confirmedAmount,
		public string $transferredAmount,
		public string $totalFee,
		public ?string $interbankFee,
		public ?string $associationFee,
		public ?string $processorFee,
		public ?string $cardType
	){}

}
