<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Actions\Approve;

final class Post extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'outbound_payments' => [
            'maxProperties' => 0,
        ],
    ];

    public \stdClass $outbound_payments {
        set {
            $this->assigning('outbound_payments', $value);
            $this->outbound_payments = $value;
        }
    }
}
