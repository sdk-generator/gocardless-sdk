<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\Notify\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class BillingRequests extends DTO
{
    #[Wire('notification_type')]
    public const string NOTIFICATION_TYPE = 'email';

    public string $redirect_uri;
}
