<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\DTO\PaymentStatusDTO;
use Znojil\Comgate\Enum;

/**
 * @extends BaseRequest<PaymentStatusDTO>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-status
 */
final class StatusRequest extends BaseRequest{

	public function __construct(
		private readonly string $transId
	){}

	public function isTestable(): bool{
		return false;
	}

	public function getUrn(): string{
		return 'status';
	}

	public function getData(): array{
		return $this->buildData(['transId' => $this->transId]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): PaymentStatusDTO{
		$data = $this->parseQueryStringResponseBody($response->getBody());

		return new PaymentStatusDTO(
			$data['test'] === 'true',
			(int) $data['price'],
			Enum\Currency::from($data['curr']),
			$data['label'],
			$data['refId'],
			$data['payerId'] ?? null,
			$data['method'] ?? null,
			$data['account'] ?? null,
			$data['email'],
			$data['name'] ?? null,
			$data['phone'] ?? null,
			$data['transId'],
			Enum\PaymentStatus::from($data['status']),
			$data['payerName'] ?? null,
			$data['payerAcc'] ?? null,
			(isset($data['fee']) && $data['fee'] !== 'unknown') ? (int) $data['fee'] : null,
			$data['vs'] ?? null,
			$data['cardValid'] ?? null,
			$data['cardNumber'] ?? null,
			isset($data['appliedFee']) ? (int) $data['appliedFee'] : null,
			$data['appliedFeeType'] ?? null,
			$data['paymentErrorReason'] ?? null,
			$data['merchant'],
			$data['secret']
		);
	}

}
