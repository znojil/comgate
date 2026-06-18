<?php
declare(strict_types=1);

namespace Znojil\Comgate\Enum;

/**
 * ISO 4217
 */
enum Currency: string{

	case Czk = 'CZK';

	case Eur = 'EUR';

	case Gbp = 'GBP';

	case Huf = 'HUF';

	case Nok = 'NOK';

	case Pln = 'PLN';

	case Ron = 'RON';

	case Sek = 'SEK';

	case Usd = 'USD';

}
