<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequest\ActionsItem\CollectCustomerDetails;

final class IncompleteFieldsDTO extends \SDKGenerator\Runtime\DTO
{
    public \TypedArray\StringArray $customer;
    public \TypedArray\StringArray $customer_billing_detail;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customer' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->customer = $list : parent::assignMember($name, $value),
            'customer_billing_detail' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->customer_billing_detail = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
