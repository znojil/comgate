<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Internal;

use Tester\Assert;
use Znojil\Comgate\Internal\Validate;
use Znojil\Comgate\Exception\InvalidArgumentException;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class ValidateTest extends \Tester\TestCase{

	public function testProductLabel(): void{
		// ASCII
		Validate::productLabel('1'); // 1
		Validate::productLabel('1234567890123456'); // 16
		Assert::exception(
			fn() => Validate::productLabel('12345678901234567'), // 17
			InvalidArgumentException::class,
			"The product label must be 1-16 characters long, current length is '17'"
		);

		// multibyte
		Validate::productLabel('á'); // 1
		Validate::productLabel('áéíóúůžščřďťň123'); // 16
		Assert::exception(
			fn() => Validate::productLabel('áéíóúůžščřďťň1234'), // 17
			InvalidArgumentException::class,
			"The product label must be 1-16 characters long, current length is '17'"
		);

		// empty
		Assert::exception(
			fn() => Validate::productLabel(''),
			InvalidArgumentException::class,
			"The product label must be 1-16 characters long, current length is '0'"
		);
	}

}

(new ValidateTest)->run();
