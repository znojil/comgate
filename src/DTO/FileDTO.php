<?php
declare(strict_types=1);

namespace Znojil\Comgate\DTO;

abstract readonly class FileDTO{

	public function __construct(
		public string $name,
		public string $content
	){}

	public function getDecodedContent(): string{
		return base64_decode($this->content);
	}

}
