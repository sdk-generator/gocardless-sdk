<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum OutboundPaymentStatus: string
{
    case Cancelled = 'cancelled';
    case Executed = 'executed';
    case Executing = 'executing';
    case Failed = 'failed';
    case PendingApproval = 'pending_approval';
    case Scheduled = 'scheduled';
    case Verifying = 'verifying';
}
