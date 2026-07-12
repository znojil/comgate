<?php
declare(strict_types=1);

namespace Znojil\Comgate\Tests\Cases\DTO;

use Tester\Assert;
use Znojil\Comgate\DTO\PaymentDTO;
use Znojil\Comgate\Enum;
use Znojil\Comgate\Exception\InvalidArgumentException;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class PaymentDTOTest extends \Tester\TestCase{

	public function testMinimalCreation(): void{
		$dto = new PaymentDTO(10000, Enum\Currency::Czk, 'Test product', 'ref-1', 'John Doe', email: 'mail@example.com');

		Assert::same(10000, $dto->price);
		Assert::same('CZK', $dto->curr);
		Assert::same('Test product', $dto->label);
		Assert::same('ref-1', $dto->refId);
		Assert::same('John Doe', $dto->fullName);
		Assert::same('mail@example.com', $dto->email);
		Assert::same('ALL', $dto->method);
	}

	public function testAcceptsStringCurrency(): void{
		$dto = new PaymentDTO(500, 'EUR', 'Test', 'ref-1', 'John Doe', email: 'mail@example.com');

		Assert::same('EUR', $dto->curr);
	}

	public function testEnumConversion(): void{
		$dto = new PaymentDTO(
			500, Enum\Currency::Czk, 'Test', 'ref-1', 'John Doe',
			country: Enum\Country::Czechia,
			billingAddrCountry: Enum\Country::Slovakia,
			email: 'mail@example.com',
			delivery: Enum\Delivery::ElectronicDelivery,
			homeDeliveryCountry: Enum\Country::UnitedKingdom,
			category: Enum\ProductCategory::PhysicalGoodsOnly,
			lang: Enum\Lang::Czech
		);

		Assert::same('CZK', $dto->curr);
		Assert::same('CZ', $dto->country);
		Assert::same('SK', $dto->billingAddrCountry);
		Assert::same('ELECTRONIC_DELIVERY', $dto->delivery);
		Assert::same('GB', $dto->homeDeliveryCountry);
		Assert::same('PHYSICAL_GOODS_ONLY', $dto->category);
		Assert::same('cs', $dto->lang);
	}

	public function testThrowsOnLabelTooLong(): void{
		Assert::exception(
			fn() => new PaymentDTO(10000, Enum\Currency::Czk, 'This label is way too long', 'ref-1', 'John Doe', email: 'mail@example.com'),
			InvalidArgumentException::class,
			"The product label must be 1-16 characters long, current length is '26'"
		);
	}

	public function testThrowsWhenNoEmailAndNoPhone(): void{
		Assert::exception(
			fn() => new PaymentDTO(10000, Enum\Currency::Czk, 'Test', 'ref-1', 'John Doe'),
			InvalidArgumentException::class,
			'Email or phone is required.'
		);
	}

	public function testAcceptsPhoneWithoutEmail(): void{
		$dto = new PaymentDTO(10000, Enum\Currency::Czk, 'Test', 'ref-1', 'John Doe', phone: '+420123456789');

		Assert::null($dto->email);
		Assert::same('+420123456789', $dto->phone);
	}

	public function testToArrayExcludesHomeDeliveryFieldsWhenNotHomeDelivery(): void{
		$dto = new PaymentDTO(
			10000, Enum\Currency::Czk, 'Test', 'ref-1', 'John Doe',
			email: 'mail@example.com',
			delivery: Enum\Delivery::ElectronicDelivery,
			homeDeliveryCity: 'Prague',
			homeDeliveryStreet: 'Main St',
			homeDeliveryPostalCode: '11000',
			homeDeliveryCountry: 'CZ'
		);

		$array = $dto->toArray();
		Assert::false(array_key_exists('homeDeliveryCity', $array));
		Assert::false(array_key_exists('homeDeliveryStreet', $array));
		Assert::false(array_key_exists('homeDeliveryPostalCode', $array));
		Assert::false(array_key_exists('homeDeliveryCountry', $array));
	}

	public function testToArrayIncludesHomeDeliveryFieldsWhenHomeDelivery(): void{
		$dto = new PaymentDTO(
			10000, Enum\Currency::Czk, 'Test', 'ref-1', 'John Doe',
			email: 'mail@example.com',
			delivery: Enum\Delivery::HomeDelivery,
			homeDeliveryCity: 'Prague',
			homeDeliveryStreet: 'Main St',
			homeDeliveryPostalCode: '11000',
			homeDeliveryCountry: 'CZ'
		);

		$array = $dto->toArray();
		Assert::same('Prague', $array['homeDeliveryCity']);
		Assert::same('Main St', $array['homeDeliveryStreet']);
		Assert::same('11000', $array['homeDeliveryPostalCode']);
		Assert::same('CZ', $array['homeDeliveryCountry']);
	}

}

(new PaymentDTOTest)->run();
