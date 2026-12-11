<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Export\MultiResource\Response;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Export\MultiResource\Response\ExportsDTO> */
final class ExportsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Export\MultiResource\Response\ExportsDTO::class;
}
