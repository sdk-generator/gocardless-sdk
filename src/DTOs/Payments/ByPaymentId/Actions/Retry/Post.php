<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payments\ByPaymentId\Actions\Retry;

use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Actions\Retry\Post\Payments;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Payments $payments;
}
