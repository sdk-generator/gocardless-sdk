<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandateImportEntries\Post;

final class ImportEntriesDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'bank_account',
        'customer',
        'links',
    ];

    protected const array VALIDATION = [
        'record_identifier' => [
            'maxLength' => 255,
        ],
    ];

    public \GoCardlessSDK\DTOs\MandateImportEntries\Post\MandateImportEntries\EntriesAmendmentDTO $amendment;
    public \GoCardlessSDK\DTOs\MandateImportEntries\Post\MandateImportEntries\BankAccountDTO $bank_account;
    public \GoCardlessSDK\DTOs\MandateImportEntries\Post\MandateImportEntries\EntriesCustomerDTO $customer;
    public \GoCardlessSDK\DTOs\MandateImportEntries\Post\MandateImportEntries\EntriesLinksDTO $links;
    public \GoCardlessSDK\DTOs\MandateImportEntries\Post\MandateImportEntries\EntriesMandateDTO $mandate;
    /**
     * A unique identifier for this entry, which you can use (once the import has been
     * processed by GoCardless) to identify the records that have been created. Limited
     * to 255 characters.
     *
     */
    public ?string $record_identifier {
        set {
            $this->assigning('record_identifier', $value);
            $this->record_identifier = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'record_identifier' => $value === null || is_string($value) ? $this->record_identifier = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
