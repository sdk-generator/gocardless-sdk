<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\Strings;
use \GoCardlessSDK\Enums\{BankAccountHolderVerificationStatus, InstitutionGuessStatus, Type2};
use \SDKRuntime\Models\DTO;

final class BillingRequestActionsItem extends DTO
{
    public Strings $available_country_codes;

    public Strings $available_currencies;

    public BillingRequestActionsItemBankAuthorisation $bank_authorisation;

    public BillingRequestActionsItemCollectCustomerDetails $collect_customer_details;

    public Strings $completes_actions;

    public InstitutionGuessStatus $institution_guess_status;

    public bool $required;

    public Strings $requires_actions;

    public BankAccountHolderVerificationStatus $status;

    public Type2 $type;
}
