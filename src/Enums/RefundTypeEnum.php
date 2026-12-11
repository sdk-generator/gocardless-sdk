<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Whether a refund was issued against a mandate or a payment. One of:
 *
 * - `payment`: <em>default</em> returns refunds created against payments only
 * - `mandate`: returns refunds created against mandates only
 *
 * Used by:
 * - refund_refund_type
 */
enum RefundTypeEnum: string
{
    case Mandate = 'mandate';
    case Payment = 'payment';
}
