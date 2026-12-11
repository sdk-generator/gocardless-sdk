<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Creditor;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Creditor\BankAccount> */
final class BankAccountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Creditor\BankAccount::class;
}
