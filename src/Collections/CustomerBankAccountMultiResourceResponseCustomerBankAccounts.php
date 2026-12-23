<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\CustomerBankAccount;
use \TypedArray\TypedCollection;

final class CustomerBankAccountMultiResourceResponseCustomerBankAccounts extends TypedCollection
{
    protected CustomerBankAccount $type;
}
