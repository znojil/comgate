<?php
declare(strict_types=1);

namespace Znojil\Comgate\Enum;

/**
 * @link https://apidoc.comgate.cz/stavy-plateb
 */
enum PaymentStatus: string{

	case Authorized = 'AUTHORIZED';

	case Cancelled = 'CANCELLED';

	case Paid = 'PAID';

	case Pending = 'PENDING';

}
