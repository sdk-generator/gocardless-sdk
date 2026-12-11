<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Status;

/**
 * The status of the institution
 *
 * Used by:
 * - institution_status
 */
enum InstitutionEnum: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
    case TemporarilyDisabled = 'temporarily_disabled';
}
