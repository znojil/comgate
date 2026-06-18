<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\DTO;

use Tester\Assert;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class FileDTOTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$encodedStr = base64_encode('Hello world!');
		$dto = new \Znojil\Comgate\Tests\Fixtures\TestableFileDTO('test.txt', $encodedStr);

		Assert::same('test.txt', $dto->name);
		Assert::same($encodedStr, $dto->content);
		Assert::same('Hello world!', $dto->getDecodedContent());
	}

}

(new FileDTOTest)->run();
