<?php
declare(strict_types=1);

namespace Znojil\Comgate\Internal;

final class Validate{

	public static function productLabel(string $label): void{
		$l = mb_strlen($label, 'UTF-8');
		if($l < 1 || $l > 16){
			throw new \Znojil\Comgate\Exception\InvalidArgumentException("The product label must be 1-16 characters long, current length is '$l'");
		}
	}

}
