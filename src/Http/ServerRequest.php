<?php
declare(strict_types=1);

namespace Znojil\Comgate\Http;

/**
 * @template-covariant T of Request
 */
interface ServerRequest{

	/**
	 * @return T
	 */
	function toRequest(\Psr\Http\Message\ServerRequestInterface $serverRequest): Request;

}
