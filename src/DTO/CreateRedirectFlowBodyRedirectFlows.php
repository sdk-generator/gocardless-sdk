<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\RedirectFlowScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateRedirectFlowBodyRedirectFlows extends DTO
{
    public ?string $description;

    public CreateRedirectFlowBodyRedirectFlowsLinks $links;

    public stdClass $metadata;

    public CreateRedirectFlowBodyRedirectFlowsPrefilledBankAccount $prefilled_bank_account;

    public CreateRedirectFlowBodyRedirectFlowsPrefilledCustomer $prefilled_customer;

    public ?RedirectFlowScheme $scheme;

    #[Required]
    public string $session_token;

    #[Required]
    public string $success_redirect_url;
}
