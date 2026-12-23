<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum CustomerSortField: string
{
    case CompanyName = 'company_name';
    case CreatedAt = 'created_at';
    case Name = 'name';
}
