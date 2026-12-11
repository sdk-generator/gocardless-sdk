<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\VerificationDetail;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\VerificationDetail\Director> */
final class DirectorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\VerificationDetail\Director::class;
}
