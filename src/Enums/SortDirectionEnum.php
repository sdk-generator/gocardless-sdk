<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The direction to sort in.
 * One of:
 *
 * - `asc`
 * - `desc`
 *
 * Used by:
 * - customer_sort_direction
 * - payment_sort_direction
 */
enum SortDirectionEnum: string
{
    case Asc = 'asc';
    case Desc = 'desc';
}
