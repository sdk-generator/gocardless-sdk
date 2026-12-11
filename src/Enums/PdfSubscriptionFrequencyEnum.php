<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * For American customers only. Frequency of the subscription being authorised by the mandate. One of `weekly`, `monthly` or `yearly`. Is required if `subscription_amount` has been provided.
 *
 * Used by:
 * - mandate_pdf_subscription_frequency
 * - subscription_interval_unit
 */
enum PdfSubscriptionFrequencyEnum: string
{
    case Monthly = 'monthly';
    case Weekly = 'weekly';
    case Yearly = 'yearly';
}
