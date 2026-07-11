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
	 * Options for the HTTP client for this request.
	 * String keys are Option::* enum values, int keys are raw CURLOPT_* constants.
	 * @return array<int|string, mixed>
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
