<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

/**
 * @extends BaseRequest<true>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-refundpos
 */
final class RefundPosRequest extends BaseRequest{

	private readonly string $date;

	/**
	 * @param int $amount in cents 10.99 => 1099
	 */
	public function __construct(
		private readonly string $vs,
		private readonly int $amount,
		string|\DateTimeInterface $date
	){
		$this->date = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;
	}

	public function isTestable(): bool{
		return false;
	}

	public function getUrn(): string{
		return 'refundPos';
	}

	public function getData(): array{
		return $this->buildData([
			'vs' => $this->vs,
			'amount' => $this->amount,
			'date' => $this->date
		]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): true{
		$this->parseQueryStringResponseBody($response->getBody());

		return true;
	}

}
