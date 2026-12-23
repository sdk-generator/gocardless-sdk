<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Branding\PayerThemes;

use \GoCardlessSDK\DTOs\Branding\PayerThemes\Post\PayerThemes;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public PayerThemes $payer_themes;
}
