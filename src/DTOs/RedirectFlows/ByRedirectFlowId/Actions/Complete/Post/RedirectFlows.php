<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\RedirectFlows\ByRedirectFlowId\Actions\Complete\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RedirectFlows extends DTO
{
    #[Required]
    public string $session_token;
}
