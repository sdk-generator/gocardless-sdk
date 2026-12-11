<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\NotificationType;

/**
 * Currently, can only be `email`.
 *
 * Used by:
 * - billing_request_notification_type
 */
enum BillingRequestEnum: string
{
    case Email = 'email';
}
