<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

/**
 * @extends BaseRequest<true>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-cancelpreauth
 */
final class CancelPreauthRequest extends BaseRequest{

	public function __construct(
		private readonly string $transId
	){}

	public function isTestable(): bool{
		return false;
	}

	public function getUrn(): string{
		return 'cancelPreauth';
	}

	public function getData(): array{
		return $this->buildData(['transId' => $this->transId]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): true{
		$this->parseQueryStringResponseBody($response->getBody());

		return true;
	}

}
