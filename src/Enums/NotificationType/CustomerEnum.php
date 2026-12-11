<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\NotificationType;

/**
 * The type of notification the customer shall receive.
 *
 * Note: today, only `payment_created`, `mandate_created` and `subscription_created`
 * notifications are actually supported. The remaining values are reserved for now.
 *
 * Making a request for an event of any other type will get a `403` `customer_notifications_notification_type_forbidden` error.
 *
 * Used by:
 * - customer_notification_type
 */
enum CustomerEnum: string
{
    case InstalmentScheduleCancelled = 'instalment_schedule_cancelled';
    case InstalmentScheduleCreated = 'instalment_schedule_created';
    case MandateBlocked = 'mandate_blocked';
    case MandateCreated = 'mandate_created';
    case PaymentCancelled = 'payment_cancelled';
    case PaymentCreated = 'payment_created';
    case SubscriptionCancelled = 'subscription_cancelled';
    case SubscriptionCreated = 'subscription_created';
}
