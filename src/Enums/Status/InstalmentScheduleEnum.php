<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * One of:
 *
 * - `pending`: we're waiting for GC to create the payments
 * - `active`: the payments have been created, and the schedule is active
 * - `creation_failed`: payment creation failed
 * - `completed`: we have passed the date of the final payment and all payments have been collected
 * - `cancelled`: the schedule has been cancelled
 * - `errored`: one or more payments have failed
 *
 * Used by:
 * - instalment_schedule_status
 */
enum InstalmentScheduleEnum: string
{
    case Active = 'active';
    case Cancelled = 'cancelled';
    case Completed = 'completed';
    case CreationFailed = 'creation_failed';
    case Errored = 'errored';
    case Pending = 'pending';
}
