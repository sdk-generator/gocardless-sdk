<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post;

final class HolderVerificationsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'links',
        'type',
    ];

    public \GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post\BankAccountHolderVerifications\VerificationsLinksDTO $links;
    /**
     * An alphanumeric reference code used by some financial institutions to identify an individual account.
     */
    public ?string $reference;
    public \GoCardlessSDK\Enums\Bank\AccountHolderVerificationType $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reference' => $value === null || is_string($value) ? $this->reference = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \GoCardlessSDK\Enums\Bank\AccountHolderVerificationType::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
