<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class BillingRequestFlow extends DTO
{
    public string $authorisation_url;

    public bool $auto_fulfil;

    public string $created_at;

    public bool $customer_details_captured;

    public ?string $exit_uri;

    public string $expires_at;

    #[Required]
    public string $id;

    public ?string $language;

    public BillingRequestFlowLinks $links;

    public bool $lock_bank_account;

    public bool $lock_currency;

    public bool $lock_customer_details;

    public ?BillingRequestFlowPrefilledBankAccount $prefilled_bank_account;

    public ?BillingRequestFlowPrefilledCustomer $prefilled_customer;

    public ?string $redirect_uri;

    public ?string $session_token;

    public bool $show_redirect_buttons;

    public bool $show_success_redirect_button;

    public bool $skip_success_screen;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
