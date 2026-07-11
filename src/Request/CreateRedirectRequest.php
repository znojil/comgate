<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO;

/**
 * Creates a payment with redirect flow (prepareOnly=false).
 * Use this for donations or cases where the payer can modify the price.
 *
 * @extends BaseRequest<string>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-create
 */
final class CreateRedirectRequest extends BaseRequest{

	public function __construct(
		private readonly DTO\PaymentDTO $payment
	){}

	public function getUrn(): string{
		return 'create';
	}

	public function getHttpClientOptions(): array{
		return [\Znojil\Comgate\Http\Option::FollowRedirects->value => false];
	}

	public function isSuccessfulResponse(int $statusCode): bool{
		return $statusCode === 302 || parent::isSuccessfulResponse($statusCode);
	}

	public function getData(): array{
		return $this->buildData([
			'prepareOnly' => false,
			...$this->payment->toArray()
		]);
	}

	/**
	 * @return string redirect URL to payment gateway
	 */
	public function createResponse(\Psr\Http\Message\ResponseInterface $response): string{
		return $response->getHeaderLine('Location');
	}

}
