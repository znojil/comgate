<?php
declare(strict_types=1);

namespace Znojil\Comgate\Request;

use Znojil\Comgate\Enum\Currency;

/**
 * @extends BaseRequest<string>
 * @link https://apidoc.comgate.cz/api/post/#operation/v1-0-recurring
 */
final class RecurringRequest extends BaseRequest{

	private readonly string $curr;

	/**
	 * @param int $price in cents 10.99 => 1099
	 * @throws \Znojil\Comgate\Exception\InvalidArgumentException if the label is not 1-16 characters long
	 */
	public function __construct(
		private readonly int $price,
		string|Currency $curr,
		private readonly string $label,
		private readonly string $refId,
		private readonly string $initRecurringId,
		private readonly ?string $account = null,
		private readonly ?string $name = null
	){
		\Znojil\Comgate\Internal\Validate::productLabel($label);

		$this->curr = $curr instanceof Currency ? $curr->value : $curr;
	}

	public function getUrn(): string{
		return 'recurring';
	}

	public function getData(): array{
		return $this->buildData([
			'price' => $this->price,
			'curr' => $this->curr,
			'label' => $this->label,
			'refId' => $this->refId,
			'initRecurringId' => $this->initRecurringId,
			'account' => $this->account,
			'name' => $this->name
		]);
	}

	public function createResponse(\Psr\Http\Message\ResponseInterface $response): string{
		$data = $this->parseQueryStringResponseBody($response->getBody());

		return $data['transId'];
	}

}
