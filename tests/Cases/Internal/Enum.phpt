<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Internal;

use Tester\Assert;
use Znojil\Comgate\Enum\Currency;
use Znojil\Comgate\Internal\Enum;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class EnumTest extends \Tester\TestCase{

	public function testBackedEnumReturnsValue(): void{
		Assert::same('CZK', Enum::toStringValue(Currency::Czk));
	}

	public function testStringReturnsItself(): void{
		Assert::same('CZK', Enum::toStringValue('CZK'));
	}

	public function testNullReturnsNull(): void{
		Assert::null(Enum::toStringValue(null));
	}

}

(new EnumTest)->run();
