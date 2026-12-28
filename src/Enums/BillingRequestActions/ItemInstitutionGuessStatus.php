<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums\BillingRequestActions;

enum ItemInstitutionGuessStatus: string
{
    case Failed = 'failed';
    case NotNeeded = 'not_needed';
    case Pending = 'pending';
    case Success = 'success';
}
