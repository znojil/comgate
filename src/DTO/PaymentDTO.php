<?php
declare(strict_types=1);

namespace Znojil\Comgate\DTO;

use Znojil\Comgate\Enum;
use Znojil\Comgate\Exception\InvalidArgumentException;
use Znojil\Comgate\Internal;

final readonly class PaymentDTO{

	public string $curr;

	public ?string $country;

	public ?string $billingAddrCountry;

	public ?string $delivery;

	public ?string $homeDeliveryCountry;

	public ?string $category;

	public ?string $lang;

	/**
	 * @param int $price in cents 10.99 => 1099
	 * @throws InvalidArgumentException if the label is not 1-16 characters long or neither email nor phone is given
	 */
	public function __construct(
		public int $price,
		string|Enum\Currency $curr,
		public string $label,
		public string $refId,
		public string $fullName,
		public string $method = Enum\MethodGroup::All->value,
		string|Enum\Country|null $country = null,
		public ?string $email = null,
		public ?string $phone = null,
		public ?string $account = null,
		public ?string $billingAddrCity = null,
		public ?string $billingAddrStreet = null,
		public ?string $billingAddrPostalCode = null,
		string|Enum\Country|null $billingAddrCountry = null,
		string|Enum\Delivery|null $delivery = null,
		public ?string $homeDeliveryCity = null,
		public ?string $homeDeliveryStreet = null,
		public ?string $homeDeliveryPostalCode = null,
		string|Enum\Country|null $homeDeliveryCountry = null,
		string|Enum\ProductCategory|null $category = null,
		public ?string $name = null,
		string|Enum\Lang|null $lang = null,
		public ?bool $preauth = null,
		public ?bool $initRecurring = null,
		public ?bool $verification = null,
		public ?string $expirationTime = null,
		public ?bool $dynamicExpiration = null,
		public ?string $url_paid = null,
		public ?string $url_cancelled = null,
		public ?string $url_pending = null,
		public ?bool $chargeUnregulatedCardFees = null,
		public ?bool $enableApplePayGooglePay = null
	){
		\Znojil\Comgate\Internal\Validate::productLabel($label);

		if($email === null && $phone === null){
			throw new InvalidArgumentException('Email or phone is required.');
		}

		$this->curr = $curr instanceof Enum\Currency ? $curr->value : $curr;
		$this->country = Internal\Enum::toStringValue($country);
		$this->billingAddrCountry = Internal\Enum::toStringValue($billingAddrCountry);
		$this->delivery = Internal\Enum::toStringValue($delivery);
		$this->homeDeliveryCountry = Internal\Enum::toStringValue($homeDeliveryCountry);
		$this->category = Internal\Enum::toStringValue($category);
		$this->lang = Internal\Enum::toStringValue($lang);
	}

	/**
	 * @return array<string, mixed>
	 */
	public function toArray(): array{
		/** @var array<string, mixed> */
		$data = get_object_vars($this);

		if($this->delivery !== Enum\Delivery::HomeDelivery->value){
			unset(
				$data['homeDeliveryCity'],
				$data['homeDeliveryStreet'],
				$data['homeDeliveryPostalCode'],
				$data['homeDeliveryCountry']
			);
		}

		return $data;
	}

}
