<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Customers\ByCustomerId;

final class Delete extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'customers' => [
            'maxProperties' => 0,
        ],
    ];

    public \stdClass $customers {
        set {
            $this->assigning('customers', $value);
            $this->customers = $value;
        }
    }
}
