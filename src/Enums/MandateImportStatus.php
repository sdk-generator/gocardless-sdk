<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum MandateImportStatus: string
{
    case Cancelled = 'cancelled';
    case Created = 'created';
    case Processed = 'processed';
    case Processing = 'processing';
    case Submitted = 'submitted';
}
