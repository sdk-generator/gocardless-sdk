<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Customer;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Customer\BankAccount> */
final class BankAccountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Customer\BankAccount::class;
}
