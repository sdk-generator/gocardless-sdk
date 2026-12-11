<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayment\ImportEntryValidationErrors;

/**
 * Validation errors for the outbound payment fields.
 */
final class OutboundPaymentDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * Errors related to the amount field.
     */
    public \TypedArray\StringArray $amount;
    /**
     * Errors related to the recipient bank account.
     */
    public \TypedArray\StringArray $recipient_bank_account;
    /**
     * Errors related to the reference field.
     */
    public \TypedArray\StringArray $reference;
    public \GoCardlessSDK\Enums\Scheme\OutboundPaymentEnum $scheme;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->amount = $list : parent::assignMember($name, $value),
            'recipient_bank_account' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->recipient_bank_account = $list : parent::assignMember($name, $value),
            'reference' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->reference = $list : parent::assignMember($name, $value),
            'scheme' => is_string($value) ? $this->scheme = \GoCardlessSDK\Enums\Scheme\OutboundPaymentEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
