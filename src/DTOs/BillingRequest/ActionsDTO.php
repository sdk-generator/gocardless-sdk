<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequest;

final class ActionsDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * List of country codes supported for collecting bank account details, for the collect_bank_account action
     */
    public \TypedArray\StringArray $available_country_codes;
    /**
     * List of currencies the current mandate supports
     */
    public \TypedArray\StringArray $available_currencies;
    /**
     * Describes the behaviour of bank authorisations, for the bank_authorisation action
     */
    public \GoCardlessSDK\DTOs\BillingRequest\ActionsItem\BankAuthorisationDTO $bank_authorisation;
    /**
     * Additional parameters to help complete the collect_customer_details action
     */
    public \GoCardlessSDK\DTOs\BillingRequest\ActionsItem\CustomerDetailsDTO $collect_customer_details;
    /**
     * Which other action types this action can complete.
     * Example: ["collect_bank_account"]
     */
    public \TypedArray\StringArray $completes_actions;
    /**
     * Describes whether we inferred the institution from the provided bank account details. One of:
     * - `not_needed`: we won't attempt to infer the institution as it is not needed. Either because it was manually selected or the billing request does not support this feature
     * - `pending`: we are waiting on the bank details in order to infer the institution
     * - `failed`: we weren't able to infer the institution
     * - `success`: we inferred the institution and added it to the resources of a Billing Request
     *
     * Example: "pending"
     */
    public \GoCardlessSDK\Enums\InstitutionGuessStatusEnum $institution_guess_status;
    /**
     * Informs you whether the action is required to fulfil the billing request or not.
     * Example: true
     */
    public bool $required;
    /**
     * Requires completing these actions before this action can be completed.
     * Example: ["collect_bank_account"]
     */
    public \TypedArray\StringArray $requires_actions;
    /**
     * Status of the action
     * Example: "pending"
     */
    public \GoCardlessSDK\Enums\AccountHolderVerificationStatusEnum $status;
    /**
     * Unique identifier for the action.
     * Example: "collect_bank_account"
     */
    public \GoCardlessSDK\Enums\Type\RequestActionsEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'available_country_codes' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->available_country_codes = $list : parent::assignMember($name, $value),
            'available_currencies' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->available_currencies = $list : parent::assignMember($name, $value),
            'completes_actions' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->completes_actions = $list : parent::assignMember($name, $value),
            'institution_guess_status' => is_string($value) ? $this->institution_guess_status = \GoCardlessSDK\Enums\InstitutionGuessStatusEnum::from($value) : parent::assignMember($name, $value),
            'required' => is_bool($value) ? $this->required = $value : parent::assignMember($name, $value),
            'requires_actions' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->requires_actions = $list : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \GoCardlessSDK\Enums\AccountHolderVerificationStatusEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \GoCardlessSDK\Enums\Type\RequestActionsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
