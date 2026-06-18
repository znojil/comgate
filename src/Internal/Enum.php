<?php
declare(strict_types=1);

namespace Znojil\Comgate\Internal;

final class Enum{

	public static function toStringValue(string|\BackedEnum|null $value): ?string{
		/** @var string|null */
		return $value instanceof \BackedEnum ? $value->value : $value;
	}

}
