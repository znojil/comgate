<?php
declare(strict_types=1);

namespace Znojil\Comgate\DTO;

final readonly class CreatedPaymentDTO{

	public function __construct(
		public ?string $transId,
		public ?string $redirect,
		public ?string $applepay,
		public ?string $applepayMessage
	){}

}
