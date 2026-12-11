<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Type of entity we will seek to match against when blocking the mandate. This
 * can currently be one of 'email', 'email_domain', 'bank_account', or 'bank_name'.
 *
 * Used by:
 * - block_block_type
 */
enum BlockTypeEnum: string
{
    case BankAccount = 'bank_account';
    case BankName = 'bank_name';
    case Email = 'email';
    case EmailDomain = 'email_domain';
}
