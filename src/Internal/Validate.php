<?php
declare(strict_types=1);

namespace Znojil\Comgate\Internal;

use Znojil\Comgate\Exception\InvalidArgumentException;

final class Validate{

	/**
	 * @throws InvalidArgumentException if the label is not 1-16 characters long
	 */
	public static function productLabel(string $label): void{
		$l = mb_strlen($label, 'UTF-8');
		if($l < 1 || $l > 16){
			throw new InvalidArgumentException("The product label must be 1-16 characters long, current length is '$l'");
		}
	}

}
