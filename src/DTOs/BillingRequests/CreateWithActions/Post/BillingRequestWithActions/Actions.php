<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions;

use \GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions\Actions\{
    CollectBankAccount, CollectCustomerDetails, ConfirmPayerDetails, SelectInstitution
};
use \SDKRuntime\Models\DTO;

final class Actions extends DTO
{
    public ?string $bank_authorisation_redirect_uri;

    public CollectBankAccount $collect_bank_account;

    public CollectCustomerDetails $collect_customer_details;

    public ConfirmPayerDetails $confirm_payer_details;

    public bool $create_bank_authorisation;

    public SelectInstitution $select_institution;
}
