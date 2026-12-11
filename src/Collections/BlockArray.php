<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Block> */
final class BlockArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Block::class;
}
