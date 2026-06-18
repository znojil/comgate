<?php
declare(strict_types=1);

namespace Znojil\Comgate\DTO;

final readonly class ConfigDTO{

	public function __construct(
		public string $merchant,
		public string $secret,
		public ?string $gateway_logo,
		public ?string $gateway_background,
		public ?string $gateway_color_page,
		public ?string $gateway_color_header,
		public ?string $gateway_signature,
		public ?string $url_paid,
		public ?string $url_cancelled,
		public ?string $url_pending,
		public ?string $url_push,
		public ?string $ip_addresses,
		public ?bool $active
	){}

}
