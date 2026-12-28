<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payments\ByPaymentId\Actions\Cancel;

use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Actions\Cancel\Post\Payments;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Payments $payments;
}
