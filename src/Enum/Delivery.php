<?php
declare(strict_types=1);

namespace Znojil\Comgate\Enum;

enum Delivery: string{

	case ElectronicDelivery = 'ELECTRONIC_DELIVERY';

	case HomeDelivery = 'HOME_DELIVERY';

	case Pickup = 'PICKUP';

}
