<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class CreateMandateImportEntryBodyMandateImportEntries extends DTO
{
    public CreateMandateImportEntryBodyMandateImportEntriesAmendment $amendment;

    #[Required]
    public CreateMandateImportEntryBodyMandateImportEntriesBankAccount $bank_account;

    #[Required]
    public CreateMandateImportEntryBodyMandateImportEntriesCustomer $customer;

    #[Required]
    public CreateMandateImportEntryBodyMandateImportEntriesLinks $links;

    public CreateMandateImportEntryBodyMandateImportEntriesMandate $mandate;

    #[Length(max: 255), NullableField]
    public ?string $record_identifier;
}
