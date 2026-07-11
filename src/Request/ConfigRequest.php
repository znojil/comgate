<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO\ConfigDTO;

/**
 * @extends BaseRequest<ConfigDTO>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-config
 * @link https://apidoc.comgate.cz/konfigurace-a-sprava-v1/
 */
final class ConfigRequest extends BaseRequest{

	public function __construct(
		private readonly ?string $gateway_logo = null,
		private readonly ?string $gateway_background = null,
		private readonly ?string $gateway_color_page = null,
		private readonly ?string $gateway_color_header = null,
		private readonly ?string $gateway_signature = null,
		private readonly ?string $url_paid = null,
		private readonly ?string $url_cancelled = null,
		private readonly ?string $url_pending = null,
		private readonly ?string $url_push = null,
		private readonly ?string $ip_addresses = null,
		private readonly ?bool $active = null
	){}

	public function isTestable(): bool{
		return false;
	}

	public function getUrn(): string{
		return 'config';
	}

	public function getData(): array{
		/** @var array<string, mixed> */
		$data = get_object_vars($this);

		return $this->buildData($data);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): ConfigDTO{
		/** @var array<string, string> */
		$data = $this->parseQueryStringResponseBody($response->getBody());

		return new ConfigDTO(
			$data['merchant'],
			$data['secret'],
			$data['gateway_logo'] !== '' ? $data['gateway_logo'] : null,
			$data['gateway_background'] !== '' ? $data['gateway_background'] : null,
			$data['gateway_color_page'] !== '' ? $data['gateway_color_page'] : null,
			$data['gateway_color_header'] !== '' ? $data['gateway_color_header'] : null,
			$data['gateway_signature'] !== '' ? $data['gateway_signature'] : null,
			$data['url_paid'] !== '' ? $data['url_paid'] : null,
			$data['url_cancelled'] !== '' ? $data['url_cancelled'] : null,
			$data['url_pending'] !== '' ? $data['url_pending'] : null,
			$data['url_push'] !== '' ? $data['url_push'] : null,
			$data['ip_addresses'] !== '' ? $data['ip_addresses'] : null,
			$data['active'] !== '' ? ($data['active'] === 'true') : null
		);
	}

}
