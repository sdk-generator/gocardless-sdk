<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\SortField;

/**
 * Field by which to sort records.
 * One of:
 *
 * - `name`
 * - `company_name`
 * - `created_at`
 *
 * Used by:
 * - customer_sort_field
 */
enum CustomerEnum: string
{
    case CompanyName = 'company_name';
    case CreatedAt = 'created_at';
    case Name = 'name';
}
