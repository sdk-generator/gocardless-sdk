<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The action that was taken on the notification. Currently this can only be `handled`,
 * which means the integrator sent the notification themselves.
 *
 * Used by:
 * - customer_notification_action_taken
 */
enum NotificationActionTakenEnum: string
{
    case Handled = 'handled';
}
