<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Mandates\ByMandateId\Actions\Reinstate;

use \GoCardlessSDK\DTOs\Mandates\ByMandateId\Actions\Reinstate\Post\Mandates;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Mandates $mandates;
}
