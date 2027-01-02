<?php
declare(strict_types=1);

namespace Znojil\Comgate;

final class Client{

	private readonly Http\Client $httpClient;

	public function __construct(
		private readonly Config $config,
		?Http\Client $httpClient = null
	){
		$this->httpClient = $httpClient ?? new Http\ZnojilClient;
	}

	/**
	 * @template TResponse
	 * @param Http\Request<TResponse> $request
	 * @return TResponse
	 * @throws Exception\ApiException if the API reported an error in a successful response
	 * @throws Exception\ClientException on 4xx
	 * @throws Exception\ServerException on 5xx
	 * @throws Exception\ResponseException on any other unsuccessful response
	 * @throws Exception\JsonResponseException if a successful response body is not valid JSON or not a JSON object or array
	 * @throws Exception\UnexpectedResponseException if a successful response body does not match the expected shape
	 */
	public function send(Http\Request $request): mixed{
		$uri = (new \Znojil\Http\Message\Uri('https://payments.comgate.cz/v1.0/' . ltrim($request->getUrn(), '/')));

		$data = $request->getData();
		$data['merchant'] = $this->config->merchant;
		$data['secret'] = $this->config->secret;

		if($request->isTestable()){
			$data['test'] = $this->config->test ? 'true' : 'false';
		}

		$response = $this->httpClient->send($request->getMethod(), $uri, $request->getHeaders(), $data, $request->getHttpClientOptions());

		$statusCode = $response->getStatusCode();
		if(!$request->isSuccessfulResponse($statusCode)){
			$body = (string) $response->getBody();
			$message = "Request failed. Result:\n" . $body;

			throw match(true){
				$statusCode >= 500 => new Exception\ServerException($message, $statusCode, $body),
				$statusCode >= 400 => new Exception\ClientException($message, $statusCode, $body),
				default => new Exception\ResponseException($message, $statusCode, $body)
			};
		}

		try{
			return $request->createResponse($response);
		}catch(Exception\ResponseException $e){
			throw $e;
		}catch(\ValueError|\TypeError|\Exception $e){
			throw new Exception\UnexpectedResponseException('Unexpected response: ' . $e->getMessage(), 0, (string) $response->getBody(), $e);
		}
	}

	/**
	 * @template TResponse
	 * @param Http\ServerRequest<Http\Request<TResponse>> $request
	 * @return TResponse
	 * @throws Exception\InvalidArgumentException if credentials are invalid or required data is missing or invalid
	 * @throws Exception\ApiException if the API reported an error in a successful response
	 * @throws Exception\ClientException on 4xx
	 * @throws Exception\ServerException on 5xx
	 * @throws Exception\ResponseException on any other unsuccessful response
	 * @throws Exception\JsonResponseException if a successful response body is not valid JSON or not a JSON object or array
	 * @throws Exception\UnexpectedResponseException if a successful response body does not match the expected shape
	 */
	public function accept(Http\ServerRequest $request, ?\Psr\Http\Message\ServerRequestInterface $serverRequest = null): mixed{
		$serverRequest ??= \Znojil\Http\Message\ServerRequest::fromGlobals();

		$data = $serverRequest->getParsedBody();

		if(
			!is_array($data)
			|| !is_string($merchant = $data['merchant'] ?? null)
			|| !is_string($secret = $data['secret'] ?? null)
			|| !hash_equals($this->config->merchant, $merchant)
			|| !hash_equals($this->config->secret, $secret)
		){
			throw new Exception\InvalidArgumentException('Invalid authentication credentials.');
		}

		return $this->send($request->toRequest($serverRequest));
	}

}
