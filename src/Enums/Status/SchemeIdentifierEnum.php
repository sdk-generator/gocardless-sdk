<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * The status of the scheme identifier. Only `active` scheme identifiers will be applied to a creditor and used against payments.
 *
 * Used by:
 * - scheme_identifier_status
 */
enum SchemeIdentifierEnum: string
{
    case Active = 'active';
    case Pending = 'pending';
}
