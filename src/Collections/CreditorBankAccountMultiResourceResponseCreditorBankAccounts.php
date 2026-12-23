<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\CreditorBankAccount;
use \TypedArray\TypedCollection;

final class CreditorBankAccountMultiResourceResponseCreditorBankAccounts extends TypedCollection
{
    protected CreditorBankAccount $type;
}
