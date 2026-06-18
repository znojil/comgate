<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Fixtures;

use Psr\Http\Message;
use Znojil\Comgate\Request\BaseRequest;

/**
 * @extends BaseRequest<null>
 */
final class TestableBaseRequest extends BaseRequest{

	public function getUrn(): string{
		return 'test';
	}

	public function getData(): array{
		return $this->buildData([
			'null' => null,
			'boolTrue' => true,
			'boolFalse' => false,
			'boolString' => 'true',
			'string' => 'String',
			'int' => 123,
			'float' => 123.45
		]);
	}

	public function createResponse(Message\ResponseInterface $response): null{
		return null;
	}

	public function parseJsonResponseBody(Message\StreamInterface $stream): array{
		return parent::parseJsonResponseBody($stream);
	}

	public function parseQueryStringResponseBody(Message\StreamInterface $stream): array{
		return parent::parseQueryStringResponseBody($stream);
	}

}
