<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\Enum;
use Znojil\Comgate\DTO\MethodDTO;
use Znojil\Comgate\Internal;

/**
 * @extends BaseRequest<list<MethodDTO>>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-methods
 */
final class MethodsRequest extends BaseRequest{

	private readonly ?string $lang;

	private readonly ?string $curr;

	private readonly ?string $country;

	/**
	 * @param ?int $price in cents 10.99 => 1099
	 */
	public function __construct(
		string|Enum\Lang|null $lang = null,
		string|Enum\Currency|null $curr = null,
		string|Enum\Country|null $country = null,
		private readonly ?int $price = null,
		private readonly ?bool $initRecurring = null,
		private readonly ?bool $verification = null,
		private readonly ?bool $preauth = null,
		private readonly ?string $expirationTime = null,
		private readonly ?bool $embedded = null,
		private readonly ?string $userAgent = null,
		private readonly ?bool $chargeUnregulatedCardFees = null,
		private readonly ?bool $enableApplePayGooglePay = null
	){
		$this->lang = Internal\Enum::toStringValue($lang);
		$this->curr = Internal\Enum::toStringValue($curr);
		$this->country = Internal\Enum::toStringValue($country);
	}

	public function isTestable(): bool{
		return false;
	}

	public function getUrn(): string{
		return 'methods';
	}

	public function getData(): array{
		return $this->buildData([
			'type' => Enum\DataFormatType::Json->value,
			'lang' => $this->lang,
			'curr' => $this->curr,
			'country' => $this->country,
			'price' => $this->price,
			'initRecurring' => $this->initRecurring,
			'verification' => $this->verification,
			'preauth' => $this->preauth,
			'expirationTime' => $this->expirationTime,
			'embedded' => $this->embedded,
			'userAgent' => $this->userAgent,
			'chargeUnregulatedCardFees' => $this->chargeUnregulatedCardFees,
			'enableApplePayGooglePay' => $this->enableApplePayGooglePay
		]);
	}

	/**
	 * @return list<MethodDTO>
	 */
	public function createResponse(\Psr\Http\Message\ResponseInterface $response): array{
		/** @var array{methods: list<array<string, string>>} */
		$data = $this->parseJsonResponseBody($response->getBody());

		return array_map(
			fn(array $v): MethodDTO => new MethodDTO(
				$v['id'],
				$v['group'],
				$v['groupLabel'],
				$v['name'],
				$v['name_short'],
				$v['description'],
				$v['logo'],
				$v['logo_120c'],
				$v['logo_240'],
				$v['logo_240c'],
				$v['logo_150s'],
				$v['logo_100s']
			),
			$data['methods']
		);
	}

}
