<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestActions;

use \GoCardlessSDK\Collections\Strings;
use \GoCardlessSDK\DTOs\BillingRequestActions\Item\{BankAuthorisation, CollectCustomerDetails};
use \GoCardlessSDK\Enums\{InstitutionGuessStatus, Status, Type2};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Strings $available_country_codes;

    public Strings $available_currencies;

    public BankAuthorisation $bank_authorisation;

    public CollectCustomerDetails $collect_customer_details;

    public Strings $completes_actions;

    public InstitutionGuessStatus $institution_guess_status;

    public bool $required;

    public Strings $requires_actions;

    public Status $status;

    public Type2 $type;
}
