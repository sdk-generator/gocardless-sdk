<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Mandates\ByMandateId\Actions\Cancel;

use \GoCardlessSDK\DTOs\Mandates\ByMandateId\Actions\Cancel\Post\Mandates;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Mandates $mandates;
}
