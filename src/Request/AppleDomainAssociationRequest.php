<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

/**
 * @extends BaseRequest<string>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-appledomainassociation
 */
final class AppleDomainAssociationRequest extends BaseRequest{

	private readonly ?string $currency;

	public function __construct(
		string|\Znojil\Comgate\Enum\Currency|null $currency = null
	){
		$this->currency = \Znojil\Comgate\Internal\Enum::toStringValue($currency);
	}

	public function isTestable(): bool{
		return false;
	}

	public function getUrn(): string{
		return 'appleDomainAssociation';
	}

	public function getData(): array{
		return $this->buildData(['currency' => $this->currency]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): string{
		$data = $this->parseQueryStringResponseBody($response->getBody());

		return $data['fileContent'];
	}

}
