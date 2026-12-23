<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum PayerAuthorisationStatus: string
{
    case Completed = 'completed';
    case Confirmed = 'confirmed';
    case Created = 'created';
    case Failed = 'failed';
    case Submitted = 'submitted';
}
