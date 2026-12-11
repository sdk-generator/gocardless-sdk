<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Who initiated the event. One of:
 *
 * - `bank`: this event was triggered by a report from the banks
 * - `gocardless`: this event was performed by GoCardless automatically
 * - `api`: this event was triggered by an API endpoint
 * - `customer`: this event was triggered by a Customer
 * - `payer`: this event was triggered by a Payer
 *
 * Used by:
 * - event_details.Origin
 */
enum OriginEnum: string
{
    case Api = 'api';
    case Bank = 'bank';
    case Customer = 'customer';
    case Gocardless = 'gocardless';
    case Payer = 'payer';
}
