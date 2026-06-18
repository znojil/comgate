<?php
declare(strict_types=1);

namespace Znojil\Comgate\Http;

/**
 * @template-covariant T the type of response object returned by createResponse()
 */
interface Request{

	function isTestable(): bool;

	function getMethod(): string;

	function getUrn(): string;

	/**
	 * @return array<string, string|string[]>
	 */
	function getHeaders(): array;

	/**
	 * @return array<mixed>
	 */
	function getData(): array;

	/**
	 * cURL options for this request.
	 * @return array<int, mixed>
	 */
	function getHttpClientOptions(): array;

	/**
	 * Check if the HTTP status code is considered successful for this request.
	 */
	function isSuccessfulResponse(int $statusCode): bool;

	/**
	 * @return T
	 */
	function createResponse(\Psr\Http\Message\ResponseInterface $httpResponse): mixed;

}
