<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Type of entity we will seek to get the associated emails and bank accounts to
 * create blocks from. This can currently be one of 'customer' or 'mandate'.
 *
 * Used by:
 * - block_reference_type
 */
enum ReferenceTypeEnum: string
{
    case Customer = 'customer';
    case Mandate = 'mandate';
}
