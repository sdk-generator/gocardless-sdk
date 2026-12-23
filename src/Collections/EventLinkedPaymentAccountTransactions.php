<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\PaymentAccountTransaction;
use \TypedArray\TypedCollection;

final class EventLinkedPaymentAccountTransactions extends TypedCollection
{
    protected PaymentAccountTransaction $type;
}
