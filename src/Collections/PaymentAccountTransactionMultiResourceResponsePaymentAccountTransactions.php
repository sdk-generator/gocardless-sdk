<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\PaymentAccountTransaction;
use \TypedArray\TypedCollection;

final class PaymentAccountTransactionMultiResourceResponsePaymentAccountTransactions extends TypedCollection
{
    protected PaymentAccountTransaction $type;
}
