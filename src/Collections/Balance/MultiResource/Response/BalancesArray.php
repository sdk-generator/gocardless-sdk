<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Balance\MultiResource\Response;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Balance\MultiResource\Response\BalancesDTO> */
final class BalancesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Balance\MultiResource\Response\BalancesDTO::class;
}
