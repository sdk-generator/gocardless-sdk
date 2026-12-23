<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateBankAuthorisationBodyBankAuthorisations extends DTO
{
    #[Required]
    public CreateBankAuthorisationBodyBankAuthorisationsLinks $links;

    public string $redirect_uri;
}
