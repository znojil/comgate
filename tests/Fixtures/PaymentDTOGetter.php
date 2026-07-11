<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Fixtures;

use Znojil\Comgate\DTO\PaymentDTO;

trait PaymentDTOGetter{

	private function getPaymentDTO(): PaymentDTO{
		return new PaymentDTO(10000, \Znojil\Comgate\Enum\Currency::Czk, 'Test', 'ref-1', 'John Doe', email: 'mail@example.com');
	}

}
