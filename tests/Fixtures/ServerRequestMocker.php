<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Fixtures;

trait ServerRequestMocker{

	private function mockServerRequest(mixed $body): \Psr\Http\Message\ServerRequestInterface{
		$mock = \Mockery::mock(\Psr\Http\Message\ServerRequestInterface::class);
		$mock->shouldReceive('getParsedBody')->andReturn($body);
		return $mock;
	}

}
