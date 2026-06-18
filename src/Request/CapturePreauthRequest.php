<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

/**
 * @extends BaseRequest<true>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-capturepreauth
 */
final class CapturePreauthRequest extends BaseRequest{

	/**
	 * @param int $amount in cents 10.99 => 1099
	 */
	public function __construct(
		private readonly string $transId,
		private readonly int $amount
	){}

	public function isTestable(): bool{
		return false;
	}

	public function getUrn(): string{
		return 'capturePreauth';
	}

	public function getData(): array{
		return $this->buildData([
			'transId' => $this->transId,
			'amount' => $this->amount
		]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): true{
		$this->parseQueryStringResponseBody($response->getBody());

		return true;
	}

}
