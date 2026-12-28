<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum BankAuthorisationAuthorisationType: string
{
    case Ais = 'ais';
    case Mandate = 'mandate';
    case Payment = 'payment';
}
