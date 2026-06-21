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

	public function toRequest(\Psr\Http\Message\ServerRequestInterface $serverRequest): StatusRequest{
		/** @var array<string, string> */
		$data = $serverRequest->getParsedBody();

		if(!isset($data['transId'])){
			throw new \Znojil\Comgate\Exception\InvalidArgumentException('Missing transaction ID.');
		}

		return new StatusRequest($data['transId']);
	}

}
