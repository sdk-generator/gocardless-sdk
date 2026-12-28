<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Enums\{OutboundPaymentCurrency, OutboundPaymentImportStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImport extends DTO
{
    public int $amount_sum;

    public string $authorisation_url;

    public string $created_at;

    public OutboundPaymentCurrency $currency;

    public OutboundPaymentImportEntryCounts $entry_counts;

    #[Required]
    public string $id;

    public OutboundPaymentImportLinks $links;

    public OutboundPaymentImportStatus $status;
}
