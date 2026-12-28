<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum MandateAuthorisationSource: string
{
    case Paper = 'paper';
    case Telephone = 'telephone';
    case Web = 'web';
}
