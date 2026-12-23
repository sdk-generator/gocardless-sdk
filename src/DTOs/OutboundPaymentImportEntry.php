<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{OutboundPaymentImportEntryVerificationResult, OutboundPaymentScheme};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntry extends DTO
{
    public ?int $amount;

    public string $created_at;

    public string $id;

    public OutboundPaymentImportEntryLinks $links;

    public ?stdClass $metadata;

    public ?string $processed_at;

    public ?string $reference;

    public OutboundPaymentScheme $scheme;

    public ?OutboundPaymentImportEntryValidationErrors $validation_errors;

    public ?OutboundPaymentImportEntryVerificationResult $verification_result;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
