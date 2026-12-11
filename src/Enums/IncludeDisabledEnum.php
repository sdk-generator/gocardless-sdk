<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Indicates whether to include temporarily disabled institutions in the response. If not provided or set to false, only enabled institutions will be returned.
 *
 * Used by:
 * - institution_include_disabled
 * - payout_item_include_2020_tax_cutover
 * - Customers.Get.Query.Action_required
 */
enum IncludeDisabledEnum: string
{
    case False_ = 'false';
    case True_ = 'true';
}
