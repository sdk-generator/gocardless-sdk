<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BankAuthorisations\Post;

use \GoCardlessSDK\DTOs\BankAuthorisations\Post\BankAuthorisations\Links;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BankAuthorisations extends DTO
{
    #[Required]
    public Links $links;

    public string $redirect_uri;
}
