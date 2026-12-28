<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum BillingRequestMandateRequestVerify: string
{
    case Always = 'always';
    case Minimum = 'minimum';
    case Recommended = 'recommended';
    case WhenAvailable = 'when_available';
}
