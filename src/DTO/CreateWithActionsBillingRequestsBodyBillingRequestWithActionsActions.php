<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActions extends DTO
{
    public ?string $bank_authorisation_redirect_uri;

    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActionsCollectBankAccount $collect_bank_account;

    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActionsCollectCustomerDetails $collect_customer_details;

    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActionsConfirmPayerDetails $confirm_payer_details;

    public bool $create_bank_authorisation;

    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActionsSelectInstitution $select_institution;
}
