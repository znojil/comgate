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
	 * @throws Exception\ServerException
	 * @throws Exception\ClientException
	 * @throws Exception\ResponseException if request not successful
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
			$message = "Request failed. Result:\n" . (string) $response->getBody();

			throw match(true){
				$statusCode >= 500 => new Exception\ServerException($message, $statusCode),
				$statusCode >= 400 => new Exception\ClientException($message, $statusCode),
				default => new Exception\ResponseException($message, $statusCode)
			};
		}

		return $request->createResponse($response);
	}

}
