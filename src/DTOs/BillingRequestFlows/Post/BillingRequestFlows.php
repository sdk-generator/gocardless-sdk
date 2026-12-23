<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestFlows\Post;

use \GoCardlessSDK\DTOs\{
    BillingRequestFlowLinks, BillingRequestFlowPrefilledBankAccount, BillingRequestFlowPrefilledCustomer
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingRequestFlows extends DTO
{
    public bool $auto_fulfil;

    public bool $customer_details_captured;

    public ?string $exit_uri;

    public ?string $language;

    #[Required]
    public BillingRequestFlowLinks $links;

    public bool $lock_bank_account;

    public bool $lock_currency;

    public bool $lock_customer_details;

    public ?BillingRequestFlowPrefilledBankAccount $prefilled_bank_account;

    public ?BillingRequestFlowPrefilledCustomer $prefilled_customer;

    public ?string $redirect_uri;

    public bool $show_redirect_buttons;

    public bool $show_success_redirect_button;

    public bool $skip_success_screen;
}
