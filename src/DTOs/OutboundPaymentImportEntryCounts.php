<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntryCounts extends DTO
{
    public int $failed_to_process;

    public int $invalid;

    public int $processed;

    public int $total;

    public int $valid;

    public int $verified;

    public int $verified_with_full_match;

    public int $verified_with_no_match;

    public int $verified_with_partial_match;

    public int $verified_with_unable_to_match;
}
