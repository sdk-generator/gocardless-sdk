<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Branding\Logos\Post;

use \GoCardlessSDK\DTOs\Branding\Logos\Post\Logos\Links;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Logos extends DTO
{
    #[Required]
    public string $image;

    public Links $links;
}
