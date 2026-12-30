<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\DTO;

use Tester\Assert;
use Znojil\Comgate\Tests\Fixtures\TestableFileDTO;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class FileDTOTest extends \Tester\TestCase{

	public function testConfiguration(): void{
		$encodedStr = base64_encode('Hello world!');
		$dto = new TestableFileDTO('test.txt', $encodedStr);

		Assert::same('test.txt', $dto->name);
		Assert::same($encodedStr, $dto->content);
		Assert::same('Hello world!', $dto->getDecodedContent());
	}

	public function testInvalidContentThrows(): void{
		Assert::exception(
			fn() => (new TestableFileDTO('test.txt', 'base64_encoded_abo_file'))->getDecodedContent(),
			\Znojil\Comgate\Exception\UnexpectedResponseException::class,
			'Content is not a valid base64 string.'
		);
	}

}

(new FileDTOTest)->run();
