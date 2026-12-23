<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\RedirectFlowScheme;
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class RedirectFlow extends DTO
{
    public string $confirmation_url;

    public string $created_at;

    public ?string $description;

    public string $id;

    public RedirectFlowLinks $links;

    public string $mandate_reference;

    public stdClass $metadata;

    public string $redirect_url;

    public ?RedirectFlowScheme $scheme;

    public string $session_token;

    public string $success_redirect_url;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
