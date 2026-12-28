<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\RedirectFlows\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\RedirectFlows\Post\RedirectFlows\{Links, PrefilledBankAccount, PrefilledCustomer};
use \GoCardlessSDK\Enums\RedirectFlowScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RedirectFlows extends DTO
{
    public ?string $description;

    public Links $links;

    public stdClass $metadata;

    public PrefilledBankAccount $prefilled_bank_account;

    public PrefilledCustomer $prefilled_customer;

    public ?RedirectFlowScheme $scheme;

    #[Required]
    public string $session_token;

    #[Required]
    public string $success_redirect_url;
}
