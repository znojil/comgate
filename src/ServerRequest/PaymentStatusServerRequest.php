<?php
declare(strict_types=1);

namespace Znojil\Comgate\ServerRequest;

use Znojil\Comgate\Http\ServerRequest;
use Znojil\Comgate\Request\StatusRequest;

/**
 * @implements ServerRequest<StatusRequest>
 * @link https://apidoc.comgate.cz/push-notifikace/
 */
final class PaymentStatusServerRequest implements ServerRequest{

	/**
	 * @throws \Znojil\Comgate\Exception\InvalidArgumentException if the transaction ID is missing or invalid
	 */
	public function toRequest(\Psr\Http\Message\ServerRequestInterface $serverRequest): StatusRequest{
		$data = $serverRequest->getParsedBody();

		if(!is_array($data) || !is_string($transId = $data['transId'] ?? null) || $transId === ''){
			throw new \Znojil\Comgate\Exception\InvalidArgumentException('Missing or invalid transaction ID.');
		}

		return new StatusRequest($transId);
	}

}
