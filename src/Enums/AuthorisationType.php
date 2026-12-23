<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum AuthorisationType: string
{
    case Ais = 'ais';
    case Mandate = 'mandate';
    case Payment = 'payment';
}
