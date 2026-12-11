<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\ImportStatus;

/**
 * The status of the outbound payment import.
 *
 * - `created`: The initial state of a new import.
 * - `validating`: Import validation in progress.
 * - `invalid`: Import validation failed.
 * - `valid`: Import validation succeeded.
 * - `processing`: Authorisation received; payments are being generated.
 * - `processed`: All entries have been successfully converted into outbound payments.
 * - `cancelled`: The import was cancelled by a user or automatically expired by the system.
 *
 * Used by:
 * - outbound_payment_import_status
 */
enum OutboundPaymentEnum: string
{
    case Cancelled = 'cancelled';
    case Created = 'created';
    case Invalid = 'invalid';
    case Processed = 'processed';
    case Processing = 'processing';
    case Valid = 'valid';
    case Validating = 'validating';
}
