<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestTemplates\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\BillingRequestMandateRequestConstraints;
use \GoCardlessSDK\DTOs\BillingRequestTemplates\Post\BillingRequestTemplates\Links;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class BillingRequestTemplates extends DTO
{
    public Links $links;

    public ?BillingRequestMandateRequestConstraints $mandate_request_constraints;

    public ?string $mandate_request_currency;

    public ?string $mandate_request_description;

    public ?stdClass $mandate_request_metadata;

    public ?string $mandate_request_scheme;

    public ?string $mandate_request_verify;

    public stdClass $metadata;

    #[Length(max: 255)]
    public string $name;

    public ?string $payment_request_amount;

    public ?string $payment_request_currency;

    public ?string $payment_request_description;

    public ?stdClass $payment_request_metadata;

    public ?string $payment_request_scheme;

    public ?string $redirect_uri;
}
