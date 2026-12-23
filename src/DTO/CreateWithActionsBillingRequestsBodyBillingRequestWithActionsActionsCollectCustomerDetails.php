<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActionsCollectCustomerDetails extends DTO
{
    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActionsCollectCustomerDetailsCustomer $customer;

    public CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActionsCollectCustomerDetailsCustomerBillingDetail $customer_billing_detail;
}
