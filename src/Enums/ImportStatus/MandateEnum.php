<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\ImportStatus;

/**
 * The status of the mandate import.
 *
 * - `created`: A new mandate import.
 * - `submitted`: After the integrator has finished adding mandates and [submitted](https://docs.gocardless.com/docs/api-reference/mandate-import#submit-a-mandate-import) the import.
 * - `cancelled`: If the integrator [cancelled](https://docs.gocardless.com/docs/api-reference/mandate-import#cancel-a-mandate-import) the mandate import.
 * - `processing`: Once a mandate import has been approved by a GoCardless team member it will be in this state while mandates are imported.
 * - `processed`: When all mandates have been imported successfully.
 *
 * Used by:
 * - mandate_import_status
 */
enum MandateEnum: string
{
    case Cancelled = 'cancelled';
    case Created = 'created';
    case Processed = 'processed';
    case Processing = 'processing';
    case Submitted = 'submitted';
}
