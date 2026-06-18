<?php
declare(strict_types=1);

namespace Znojil\Comgate\DTO;

final readonly class MethodDTO{

	public function __construct(
		public string $id,
		public string $group,
		public string $groupLabel,
		public string $name,
		public string $nameShort,
		public string $description,
		public string $logo,
		public string $logo120c,
		public string $logo240,
		public string $logo240c,
		public string $logo150s,
		public string $logo100s
	){}

}
