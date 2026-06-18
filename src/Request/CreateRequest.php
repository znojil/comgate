<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO;

/**
 * @extends BaseRequest<DTO\CreatedPaymentDTO>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-create
 */
final class CreateRequest extends BaseRequest{

	public function __construct(
		private readonly DTO\PaymentDTO $payment
	){}

	public function getUrn(): string{
		return 'create';
	}

	public function getData(): array{
		return $this->buildData([
			'prepareOnly' => true,
			...$this->payment->toArray()
		]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): DTO\CreatedPaymentDTO{
		$data = $this->parseQueryStringResponseBody($response->getBody());

		return new DTO\CreatedPaymentDTO(
			$data['transId'] ?? null,
			$data['redirect'] ?? null,
			$data['applepay'] ?? null,
			$data['applepayMessage'] ?? null
		);
	}

}
