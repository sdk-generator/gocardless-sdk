<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Verification preference for the mandate. One of:
 *
 * - `minimum`: only verify if absolutely required, such as when part of scheme rules
 * - `recommended`: in addition to `minimum`, use the GoCardless payment intelligence solution to decide if a payer should be verified
 * - `when_available`: if verification mechanisms are available, use them
 * - `always`: as `when_available`, but fail to create the Billing Request if a mechanism isn't available
 *
 * By default, all Billing Requests use the `recommended` verification preference. It uses GoCardless payment intelligence solution to determine if a payer is fraudulent or not. The verification mechanism is based on the response and the payer may be asked to verify themselves. If the feature is not available, `recommended` behaves like `minimum`.
 *
 * If you never wish to take advantage of our reduced risk products and Verified Mandates as they are released in new schemes, please use the `minimum` verification preference.
 *
 * See [Billing Requests: Creating Verified Mandates](https://docs.gocardless.com/docs/collect-payments/setting-up-mandates/verified-mandates)
 * for more information.
 *
 * Used by:
 * - billing_request_mandate_request_verify
 */
enum MandateRequestVerifyEnum: string
{
    case Always = 'always';
    case Minimum = 'minimum';
    case Recommended = 'recommended';
    case WhenAvailable = 'when_available';
}
