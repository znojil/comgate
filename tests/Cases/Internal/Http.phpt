<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\Internal;

use Tester\Assert;
use Znojil\Comgate\Internal\Http;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class HttpTest extends \Tester\TestCase{

	public function testParsesRfc5987Filename(): void{
		Assert::same('výpis.csv', Http::getFilenameFromHeader("attachment; filename*=UTF-8''v%C3%BDpis.csv"));
	}

	public function testParsesClassicQuotedFilename(): void{
		Assert::same('statement.csv', Http::getFilenameFromHeader('attachment; filename="statement.csv"'));
	}

	public function testParsesClassicUnquotedFilename(): void{
		Assert::same('statement.csv', Http::getFilenameFromHeader('attachment; filename=statement.csv'));
	}

	public function testReturnsNullOnNoMatch(): void{
		Assert::null(Http::getFilenameFromHeader('attachment'));
	}

	public function testPrefersRfc5987OverClassic(): void{
		Assert::same('správný.csv', Http::getFilenameFromHeader("attachment; filename=\"fallback.csv\"; filename*=UTF-8''spr%C3%A1vn%C3%BD.csv"));
	}

}

(new HttpTest)->run();
