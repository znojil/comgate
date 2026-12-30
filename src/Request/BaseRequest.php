<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Psr\Http\Message\StreamInterface;
use Znojil\Comgate\Exception;
use Znojil\Comgate\Http\Request;

/**
 * @template T
 * @implements Request<T>
 */
abstract class BaseRequest implements Request{

	public function isTestable(): bool{
		return true;
	}

	final public function getMethod(): string{
		return 'POST';
	}

	public function getHeaders(): array{
		return ['Content-Type' => 'application/x-www-form-urlencoded'];
	}

	public function getHttpClientOptions(): array{
		return [];
	}

	public function isSuccessfulResponse(int $statusCode): bool{
		return $statusCode >= 200 && $statusCode < 300;
	}

	/**
	 * @param array<string, mixed> $mapping
	 * @return array<string, mixed>
	 */
	protected function buildData(array $mapping): array{
		$data = [];
		foreach($mapping as $k => $v){
			if($v !== null){
				$data[$k] = is_bool($v) ? ($v ? 'true' : 'false') : $v;
			}
		}

		return $data;
	}

	/**
	 * @return array<int|string, mixed>
	 * @throws Exception\JsonResponseException if malformed JSON or unexpected response body shape
	 * @throws Exception\ApiException
	 */
	protected function parseJsonResponseBody(StreamInterface $stream): array{
		$body = (string) $stream;

		try{
			$data = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
		}catch(\JsonException $e){
			throw new Exception\JsonResponseException($e->getMessage(), $e->getCode(), $body, $e);
		}

		if(!is_array($data)){
			throw new Exception\JsonResponseException('Expected JSON object or array in response body.', 0, $body);
		}

		$this->throwOnApiError($data, $body);

		return $data;
	}

	/**
	 * @return array<string, string>
	 * @throws Exception\ApiException
	 */
	protected function parseQueryStringResponseBody(StreamInterface $stream): array{
		$body = (string) $stream;
		parse_str($body, $data);
		/** @var array<string, string> $data */

		$this->throwOnApiError($data, $body);

		return $data;
	}

	/**
	 * @param array<int|string, mixed> $data
	 */
	private function throwOnApiError(array $data, string $responseBody): void{
		// {"code": 1400, "message": "..."} or code=1400&message=...
		if(isset($data['code']) && is_scalar($data['code']) && (int) $data['code'] !== 0){
			throw new Exception\ApiException(
				(isset($data['message']) && is_string($data['message']))
					? $data['message']
					: 'Unknown error.',
				(int) $data['code'],
				$responseBody
			);
		}

		// {"error": {"code": 1400, "message": "..."}}
		if(isset($data['error']) && is_array($data['error'])){
			throw new Exception\ApiException(
				(isset($data['error']['message']) && is_string($data['error']['message']))
					? $data['error']['message']
					: 'Unknown error.',
				(isset($data['error']['code']) && is_scalar($data['error']['code']))
					? (int) $data['error']['code']
					: 0,
				$responseBody
			);
		}
	}

}
