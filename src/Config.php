<?php
declare(strict_types=1);

namespace Znojil\Comgate;

final readonly class Config{

	public function __construct(
		public string $merchant,
		public string $secret,
		public bool $test
	){}

}
