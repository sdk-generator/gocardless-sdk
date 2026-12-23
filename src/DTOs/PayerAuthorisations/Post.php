<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\PayerAuthorisations;

use \GoCardlessSDK\DTOs\PayerAuthorisations\Post\PayerAuthorisations;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public PayerAuthorisations $payer_authorisations;
}
