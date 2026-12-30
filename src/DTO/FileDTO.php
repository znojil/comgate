<?php
declare(strict_types=1);

namespace Znojil\Comgate\DTO;

use Znojil\Comgate\Exception\UnexpectedResponseException;

abstract readonly class FileDTO{

	public function __construct(
		public string $name,
		public string $content
	){}

	/**
	 * @throws UnexpectedResponseException if the content is not valid base64
	 */
	public function getDecodedContent(): string{
		if(($decoded = base64_decode($this->content, true)) === false){
			throw new UnexpectedResponseException('Content is not a valid base64 string.');
		}

		return $decoded;
	}

}
