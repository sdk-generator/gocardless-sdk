<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * One of:
 *
 * - `successfully_processed`: the entry has been imported and the associated records created.
 * - `unsuccessfully_processed`: the entry could not be processed due to an error, see the 'processing_errors' value
 *
 * Used by:
 * - mandate_import_entry_status
 */
enum ImportEntryStatusEnum: string
{
    case SuccessfullyProcessed = 'successfully_processed';
    case UnsuccessfullyProcessed = 'unsuccessfully_processed';
}
