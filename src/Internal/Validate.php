<?php
declare(strict_types=1);

namespace Znojil\Comgate\Internal;

final class Validate{

	public static function productLabel(string $label): void{
		if(($l = mb_strlen($label, 'UTF-8')) > 16){
			throw new \Znojil\Comgate\Exception\InvalidArgumentException("The product label is too long: maximum is 16 characters, current length is '$l'");
		}
	}

}
