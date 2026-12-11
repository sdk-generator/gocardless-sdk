<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * One of:
 *
 * - `pending_customer_approval`: the subscription is waiting for customer approval before becoming active
 * - `customer_approval_denied`: the customer did not approve the subscription
 * - `active`: the subscription is currently active and will continue to create payments
 * - `finished`: all of the payments scheduled for creation under this subscription have been created
 * - `cancelled`: the subscription has been cancelled and will no longer create payments
 * - `paused`: the subscription has been paused and will not create payments
 *
 * Used by:
 * - subscription_status
 */
enum SubscriptionEnum: string
{
    case Active = 'active';
    case Cancelled = 'cancelled';
    case CustomerApprovalDenied = 'customer_approval_denied';
    case Finished = 'finished';
    case Paused = 'paused';
    case PendingCustomerApproval = 'pending_customer_approval';
}
