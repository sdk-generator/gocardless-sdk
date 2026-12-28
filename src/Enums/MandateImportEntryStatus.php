<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum MandateImportEntryStatus: string
{
    case SuccessfullyProcessed = 'successfully_processed';
    case UnsuccessfullyProcessed = 'unsuccessfully_processed';
}
