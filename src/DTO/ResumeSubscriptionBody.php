<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ResumeSubscriptionBody extends DTO
{
    public ResumeSubscriptionBodySubscriptions $subscriptions;
}
