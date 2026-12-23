<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class BillingRequestTemplate extends DTO
{
    #[Required]
    public string $authorisation_url;

    #[Required]
    public string $created_at;

    #[Required]
    public string $id;

    #[Required, NullableField]
    public ?BillingRequestMandateRequestConstraints $mandate_request_constraints;

    #[Required, NullableField]
    public ?string $mandate_request_currency;

    #[Required, NullableField]
    public ?string $mandate_request_description;

    #[Required, NullableField]
    public ?stdClass $mandate_request_metadata;

    #[Required, NullableField]
    public ?string $mandate_request_scheme;

    #[Required, NullableField]
    public ?string $mandate_request_verify;

    #[Required]
    public stdClass $metadata;

    #[Required, Length(max: 255)]
    public string $name;

    #[Required, NullableField]
    public ?string $payment_request_amount;

    #[Required, NullableField]
    public ?string $payment_request_currency;

    #[Required, NullableField]
    public ?string $payment_request_description;

    #[Required, NullableField]
    public ?stdClass $payment_request_metadata;

    #[Required, NullableField]
    public ?string $payment_request_scheme;

    #[Required, NullableField]
    public ?string $redirect_uri;

    #[Required]
    public string $updated_at;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
