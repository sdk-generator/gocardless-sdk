<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandateImports\Post;

use \GoCardlessSDK\DTOs\MandateImports\Post\MandateImports\Links;
use \GoCardlessSDK\Enums\PayerAuthorisationMandateScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MandateImports extends DTO
{
    public Links $links;

    #[Required]
    public PayerAuthorisationMandateScheme $scheme;
}
