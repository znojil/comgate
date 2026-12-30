<?php
declare(strict_types=1);

namespace Znojil\Comgate\Internal;

final class Http{

	public static function getFilenameFromHeader(string $header): ?string{
		// RFC 5987 (filename*=UTF-8''...)
		if(preg_match('~filename\*=\s*UTF-8\'\'([^;\n]*)~i', $header, $m) === 1){
			return basename(rawurldecode($m[1]));
		}

		// classic (filename="...")
		if(preg_match('~filename=["\']?([^"\';\n]+)["\']?~', $header, $m) === 1){
			return basename($m[1]);
		}

		return null;
	}

}
