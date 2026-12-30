<?php
declare(strict_types=1);

namespace Znojil\Comgate\Exception;

class ResponseException extends \RuntimeException implements Exception{

	public function __construct(
		string $message,
		int $code = 0,
		public readonly ?string $responseBody = null,
		?\Throwable $previous = null
	){
		parent::__construct($message, $code, $previous);
	}

}
