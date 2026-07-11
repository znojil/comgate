<?php
declare(strict_types=1);

namespace Znojil\Comgate\Http;

use Psr\Http\Message;
use Znojil\Http;

final class ZnojilClient implements Client{

	private readonly Http\Client $client;

	public function __construct(
		?Http\Client $client = null
	){
		$this->client = $client ?? new Http\Client;
	}

	public function send(string $method, string|Message\UriInterface $uri, array $headers = [], mixed $data = null, array $options = []): Message\ResponseInterface{
		return $this->client->sendRequest(
			(new Http\RequestFactory)->createRequest($method, $uri, $headers, $data),
			$this->translateOptions($options)
		);
	}

	/**
	 * @param array<int|string, mixed> $options
	 * @return array<int, mixed>
	 */
	private function translateOptions(array $options): array{
		$translated = [];
		foreach($options as $key => $value){
			if(is_string($key)){
				$key = match(Option::tryFrom($key)){
					Option::FollowRedirects => CURLOPT_FOLLOWLOCATION,
					null => throw new \Znojil\Comgate\Exception\InvalidArgumentException("Unknown HTTP client option '$key'.")
				};
			}

			$translated[$key] = $value;
		}

		return $translated;
	}

}
