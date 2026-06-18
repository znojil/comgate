<?php
declare(strict_types=1);

namespace Znojil\Comgate\Enum;

/**
 * @link https://apidoc.comgate.cz/metody-platebni-brany/
 */
enum MethodGroup: string{

	case All = 'ALL';

	case BankAll = 'BANK_ALL';

	case BankOnly = 'BANK_ONLY';

	case CardAll = 'CARD_ALL';

	case LaterAll = 'LATER_ALL';

	case LoanAll = 'LOAN_ALL';

	case PartAll = 'PART_ALL';

	case ApplepayRedirect = 'APPLEPAY_REDIRECT';

	case GooglepayRedirect = 'GOOGLEPAY_REDIRECT';

}
