<?php
declare(strict_types=1);

namespace Znojil\Comgate\DTO;

use Znojil\Comgate\Enum;

final readonly class PaymentStatusDTO{

	/**
	 * @param int $price in cents 10.99 => 1099
	 */
	public function __construct(
		public bool $test,
		public int $price,
		public Enum\Currency $curr,
		public string $label,
		public string $refId,
		public ?string $payerId,
		public ?string $method,
		public ?string $account,
		public string $email,
		public ?string $name,
		public ?string $phone,
		public string $transId,
		public ?Enum\PaymentStatus $status,
		public ?string $payerName,
		public ?string $payerAcc,
		public ?int $fee,
		public ?string $vs,
		public ?string $cardValid,
		public ?string $cardNumber,
		public ?int $appliedFee,
		public ?string $appliedFeeType,
		public ?string $paymentErrorReason,
		public string $merchant,
		public string $secret
	){}

}
