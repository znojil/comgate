<?php
declare(strict_types=1);

namespace Znojil\Comgate\Http;

use Psr\Http\Message;

interface Client{

	/**
	 * @param array<string, string|string[]> $headers
	 * @param array<int|string, mixed> $options request options: string keys are Option::* enum values (transport-agnostic, must be honored by every implementation), int keys are raw CURLOPT_* constants for cURL-based clients
	 */
	function send(string $method, string|Message\UriInterface $uri, array $headers = [], mixed $data = null, array $options = []): Message\ResponseInterface;

}
