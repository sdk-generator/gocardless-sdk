# GoCardless SDK for PHP: operations

[All 139 operations](#operation-index) are available under `GoCardlessSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## Enum imports

Import the enum declared on the field. Related operations can share a type when they use the same schema. For example, [`EventSourceType`](../src/Enums/EventSourceType.php) is imported as follows.

```php
use \GoCardlessSDK\Enums\EventSourceType;
```

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/Customers/ByCustomerId/DateOfBirth/Post.php) in this SDK.

```php
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\DateOfBirth\Post;
```

## Enum example

For [`Payout`](../src/DTOs/Payout.php), check that `currency` is set before comparing it with [`PayoutCurrency`](../src/Enums/PayoutCurrency.php). This example uses the wire value `AUD`.

```php
use \GoCardlessSDK\Enums\PayoutCurrency;

$matches = isset($record->currency) && $record->currency === PayoutCurrency::AUD;
```

## Operation example

Configure `$connector` with `http_errors: true` and the `bearerAuth` scheme as in the [offline test](../Tests/DateOfBirthContractTest.php). Use the customer ID in the path and the API version in the headers.

```php
use \GoCardlessSDK\Api\Customers\ByCustomerId\DateOfBirthApi;
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\DateOfBirth\Post;
use \GoCardlessSDK\Headers\Customers\ByCustomerId\DateOfBirth\Post as DateOfBirthHeaders;

$body = Post::hydrate((object) [
    'customers' => (object) ['date_of_birth' => '1990-01-01'],
]);

$result = DateOfBirthApi::postByCustomerId(
    $customerId,
    $body,
    headers: new DateOfBirthHeaders(['GoCardless-Version' => '2015-07-06']),
    connector: $connector,
);
```

Read `$result->customers->id` after HTTP 201 or an idempotent HTTP 200. An undocumented HTTP 202 raises `SDKRuntime\ApiException`.

## Operation index

| Operation | HTTP | Path | Method under `GoCardlessSDK\Api` |
| --- | --- | --- | --- |
| List balances | GET | `/balances` | [`BalancesApi::get()`](../src/Api/BalancesApi.php#L17) |
| Get encrypted bank details | GET | `/bank_account_details/{customer_bank_account_id}` | [`BankAccountDetailsApi::getByCustomerBankAccountId()`](../src/Api/BankAccountDetailsApi.php#L19) |
| Create a bank account holder verification. | POST | `/bank_account_holder_verifications` | [`BankAccountHolderVerificationsApi::post()`](../src/Api/BankAccountHolderVerificationsApi.php#L25) |
| Get a bank account holder verification. | GET | `/bank_account_holder_verifications/{bank_account_holder_verification_id}` | [`BankAccountHolderVerificationsApi::getByBankAccountHolderVerificationId()`](../src/Api/BankAccountHolderVerificationsApi.php#L48) |
| Create a Bank Authorisation | POST | `/bank_authorisations` | [`BankAuthorisationsApi::post()`](../src/Api/BankAuthorisationsApi.php#L23) |
| Get a Bank Authorisation | GET | `/bank_authorisations/{bank_authorisation_id}` | [`BankAuthorisationsApi::getByBankAuthorisationId()`](../src/Api/BankAuthorisationsApi.php#L46) |
| Perform a bank details lookup | POST | `/bank_details_lookups` | [`BankDetailsLookupsApi::post()`](../src/Api/BankDetailsLookupsApi.php#L17) |
| Create a Billing Request Flow | POST | `/billing_request_flows` | [`BillingRequestFlowsApi::post()`](../src/Api/BillingRequestFlowsApi.php#L17) |
| Initialise a Billing Request Flow | POST | `/billing_request_flows/{billing_request_flow_id}/actions/initialise` | [`BillingRequestFlows\ByBillingRequestFlowId\Actions\InitialiseApi::postByBillingRequestFlowId()`](../src/Api/BillingRequestFlows/ByBillingRequestFlowId/Actions/InitialiseApi.php#L19) |
| List Billing Request Templates | GET | `/billing_request_templates` | [`BillingRequestTemplatesApi::get()`](../src/Api/BillingRequestTemplatesApi.php#L37) |
| Create a Billing Request Template | POST | `/billing_request_templates` | [`BillingRequestTemplatesApi::post()`](../src/Api/BillingRequestTemplatesApi.php#L59) |
| Get a single Billing Request Template | GET | `/billing_request_templates/{billing_request_template_id}` | [`BillingRequestTemplatesApi::getByBillingRequestTemplateId()`](../src/Api/BillingRequestTemplatesApi.php#L82) |
| Update a Billing Request Template | PUT | `/billing_request_templates/{billing_request_template_id}` | [`BillingRequestTemplatesApi::putByBillingRequestTemplateId()`](../src/Api/BillingRequestTemplatesApi.php#L104) |
| List Billing Requests | GET | `/billing_requests` | [`BillingRequestsApi::get()`](../src/Api/BillingRequestsApi.php#L28) |
| Create a Billing Request | POST | `/billing_requests` | [`BillingRequestsApi::post()`](../src/Api/BillingRequestsApi.php#L50) |
| Create a Billing Request with Actions | POST | `/billing_requests/create_with_actions` | [`BillingRequests\CreateWithActionsApi::post()`](../src/Api/BillingRequests/CreateWithActionsApi.php#L19) |
| Get a single Billing Request | GET | `/billing_requests/{billing_request_id}` | [`BillingRequestsApi::getByBillingRequestId()`](../src/Api/BillingRequestsApi.php#L73) |
| Cancel a Billing Request | POST | `/billing_requests/{billing_request_id}/actions/cancel` | [`BillingRequests\ByBillingRequestId\Actions\CancelApi::postByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/Actions/CancelApi.php#L20) |
| Change currency | POST | `/billing_requests/{billing_request_id}/actions/choose_currency` | [`BillingRequests\ByBillingRequestId\Actions\ChooseCurrencyApi::postByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/Actions/ChooseCurrencyApi.php#L20) |
| Collect bank account details | POST | `/billing_requests/{billing_request_id}/actions/collect_bank_account` | [`BillingRequests\ByBillingRequestId\Actions\CollectBankAccountApi::postByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/Actions/CollectBankAccountApi.php#L20) |
| Collect customer details | POST | `/billing_requests/{billing_request_id}/actions/collect_customer_details` | [`BillingRequests\ByBillingRequestId\Actions\CollectCustomerDetailsApi::postByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/Actions/CollectCustomerDetailsApi.php#L20) |
| Confirm the payer details | POST | `/billing_requests/{billing_request_id}/actions/confirm_payer_details` | [`BillingRequests\ByBillingRequestId\Actions\ConfirmPayerDetailsApi::postByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/Actions/ConfirmPayerDetailsApi.php#L20) |
| Trigger fallback | POST | `/billing_requests/{billing_request_id}/actions/fallback` | [`BillingRequests\ByBillingRequestId\Actions\FallbackApi::postByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/Actions/FallbackApi.php#L19) |
| Fulfil a Billing Request | POST | `/billing_requests/{billing_request_id}/actions/fulfil` | [`BillingRequests\ByBillingRequestId\Actions\FulfilApi::postByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/Actions/FulfilApi.php#L20) |
| Notify the customer | POST | `/billing_requests/{billing_request_id}/actions/notify` | [`BillingRequests\ByBillingRequestId\Actions\NotifyApi::postByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/Actions/NotifyApi.php#L20) |
| Select institution for a Billing Request | POST | `/billing_requests/{billing_request_id}/actions/select_institution` | [`BillingRequests\ByBillingRequestId\Actions\SelectInstitutionApi::postByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/Actions/SelectInstitutionApi.php#L20) |
| List institutions for Billing Request | GET | `/billing_requests/{billing_request_id}/institutions` | [`BillingRequests\ByBillingRequestId\InstitutionsApi::getByBillingRequestId()`](../src/Api/BillingRequests/ByBillingRequestId/InstitutionsApi.php#L19) |
| List multiple blocks | GET | `/blocks` | [`BlocksApi::get()`](../src/Api/BlocksApi.php#L28) |
| Create a block | POST | `/blocks` | [`BlocksApi::post()`](../src/Api/BlocksApi.php#L50) |
| Create blocks by reference | POST | `/blocks/block_by_ref` | [`Blocks\BlockByRefApi::post()`](../src/Api/Blocks/BlockByRefApi.php#L17) |
| Get a single block | GET | `/blocks/{block_id}` | [`BlocksApi::getByBlockId()`](../src/Api/BlocksApi.php#L73) |
| Disable a block | POST | `/blocks/{block_id}/actions/disable` | [`Blocks\ByBlockId\Actions\DisableApi::postByBlockId()`](../src/Api/Blocks/ByBlockId/Actions/DisableApi.php#L19) |
| Enable a block | POST | `/blocks/{block_id}/actions/enable` | [`Blocks\ByBlockId\Actions\EnableApi::postByBlockId()`](../src/Api/Blocks/ByBlockId/Actions/EnableApi.php#L19) |
| Create a logo associated with a creditor | POST | `/branding/logos` | [`Branding\LogosApi::post()`](../src/Api/Branding/LogosApi.php#L17) |
| Create a payer theme associated with a creditor | POST | `/branding/payer_themes` | [`Branding\PayerThemesApi::post()`](../src/Api/Branding/PayerThemesApi.php#L17) |
| List creditor bank accounts | GET | `/creditor_bank_accounts` | [`CreditorBankAccountsApi::get()`](../src/Api/CreditorBankAccountsApi.php#L28) |
| Create a creditor bank account | POST | `/creditor_bank_accounts` | [`CreditorBankAccountsApi::post()`](../src/Api/CreditorBankAccountsApi.php#L50) |
| Get a single creditor bank account | GET | `/creditor_bank_accounts/{creditor_bank_account_id}` | [`CreditorBankAccountsApi::getByCreditorBankAccountId()`](../src/Api/CreditorBankAccountsApi.php#L73) |
| Disable a creditor bank account | POST | `/creditor_bank_accounts/{creditor_bank_account_id}/actions/disable` | [`CreditorBankAccounts\ByCreditorBankAccountId\Actions\DisableApi::postByCreditorBankAccountId()`](../src/Api/CreditorBankAccounts/ByCreditorBankAccountId/Actions/DisableApi.php#L19) |
| List creditors | GET | `/creditors` | [`CreditorsApi::get()`](../src/Api/CreditorsApi.php#L33) |
| Create a creditor | POST | `/creditors` | [`CreditorsApi::post()`](../src/Api/CreditorsApi.php#L55) |
| Get a single creditor | GET | `/creditors/{creditor_id}` | [`CreditorsApi::getByCreditorId()`](../src/Api/CreditorsApi.php#L78) |
| Update a creditor | PUT | `/creditors/{creditor_id}` | [`CreditorsApi::putByCreditorId()`](../src/Api/CreditorsApi.php#L100) |
| List exchange rates | GET | `/currency_exchange_rates` | [`CurrencyExchangeRatesApi::get()`](../src/Api/CurrencyExchangeRatesApi.php#L17) |
| List customer bank accounts | GET | `/customer_bank_accounts` | [`CustomerBankAccountsApi::get()`](../src/Api/CustomerBankAccountsApi.php#L35) |
| Create a customer bank account | POST | `/customer_bank_accounts` | [`CustomerBankAccountsApi::post()`](../src/Api/CustomerBankAccountsApi.php#L57) |
| Get a single customer bank account | GET | `/customer_bank_accounts/{customer_bank_account_id}` | [`CustomerBankAccountsApi::getByCustomerBankAccountId()`](../src/Api/CustomerBankAccountsApi.php#L80) |
| Update a customer bank account | PUT | `/customer_bank_accounts/{customer_bank_account_id}` | [`CustomerBankAccountsApi::putByCustomerBankAccountId()`](../src/Api/CustomerBankAccountsApi.php#L102) |
| Disable a customer bank account | POST | `/customer_bank_accounts/{customer_bank_account_id}/actions/disable` | [`CustomerBankAccounts\ByCustomerBankAccountId\Actions\DisableApi::postByCustomerBankAccountId()`](../src/Api/CustomerBankAccounts/ByCustomerBankAccountId/Actions/DisableApi.php#L19) |
| Handle a notification | POST | `/customer_notifications/{customer_notification_id}/actions/handle` | [`CustomerNotifications\ByCustomerNotificationId\Actions\HandleApi::postByCustomerNotificationId()`](../src/Api/CustomerNotifications/ByCustomerNotificationId/Actions/HandleApi.php#L20) |
| List customers | GET | `/customers` | [`CustomersApi::get()`](../src/Api/CustomersApi.php#L39) |
| Create a customer | POST | `/customers` | [`CustomersApi::post()`](../src/Api/CustomersApi.php#L61) |
| Remove a customer | DELETE | `/customers/{customer_id}` | [`CustomersApi::deleteByCustomerId()`](../src/Api/CustomersApi.php#L84) |
| Get a single customer | GET | `/customers/{customer_id}` | [`CustomersApi::getByCustomerId()`](../src/Api/CustomersApi.php#L107) |
| Update a customer | PUT | `/customers/{customer_id}` | [`CustomersApi::putByCustomerId()`](../src/Api/CustomersApi.php#L129) |
| Submit a customer’s date of birth | POST | `/customers/{customer_id}/date_of_birth` | [`Customers\ByCustomerId\DateOfBirthApi::postByCustomerId()`](../src/Api/Customers/ByCustomerId/DateOfBirthApi.php#L20) |
| List events | GET | `/events` | [`EventsApi::get()`](../src/Api/EventsApi.php#L23) |
| Get a single event | GET | `/events/{event_id}` | [`EventsApi::getByEventId()`](../src/Api/EventsApi.php#L45) |
| List exports | GET | `/exports` | [`ExportsApi::get()`](../src/Api/ExportsApi.php#L23) |
| Get a single export | GET | `/exports/{export_id}` | [`ExportsApi::getByExportId()`](../src/Api/ExportsApi.php#L45) |
| Funds availability | GET | `/funds_availability/{mandate_id}` | [`FundsAvailabilityApi::getByMandateId()`](../src/Api/FundsAvailabilityApi.php#L19) |
| List instalment schedules | GET | `/instalment_schedules` | [`InstalmentSchedulesApi::get()`](../src/Api/InstalmentSchedulesApi.php#L30) |
| Create (with dates) | POST | `/instalment_schedules/create_with_dates` | [`InstalmentSchedules\CreateWithDatesApi::post()`](../src/Api/InstalmentSchedules/CreateWithDatesApi.php#L19) |
| Create (with schedule) | POST | `/instalment_schedules/create_with_schedule` | [`InstalmentSchedules\CreateWithScheduleApi::post()`](../src/Api/InstalmentSchedules/CreateWithScheduleApi.php#L19) |
| Get a single instalment schedule | GET | `/instalment_schedules/{instalment_schedule_id}` | [`InstalmentSchedulesApi::getByInstalmentScheduleId()`](../src/Api/InstalmentSchedulesApi.php#L52) |
| Update an instalment schedule | PUT | `/instalment_schedules/{instalment_schedule_id}` | [`InstalmentSchedulesApi::putByInstalmentScheduleId()`](../src/Api/InstalmentSchedulesApi.php#L74) |
| Cancel an instalment schedule | POST | `/instalment_schedules/{instalment_schedule_id}/actions/cancel` | [`InstalmentSchedules\ByInstalmentScheduleId\Actions\CancelApi::postByInstalmentScheduleId()`](../src/Api/InstalmentSchedules/ByInstalmentScheduleId/Actions/CancelApi.php#L20) |
| List Institutions | GET | `/institutions` | [`InstitutionsApi::get()`](../src/Api/InstitutionsApi.php#L17) |
| List all mandate import entries | GET | `/mandate_import_entries` | [`MandateImportEntriesApi::get()`](../src/Api/MandateImportEntriesApi.php#L22) |
| Add a mandate import entry | POST | `/mandate_import_entries` | [`MandateImportEntriesApi::post()`](../src/Api/MandateImportEntriesApi.php#L44) |
| Create a new mandate import | POST | `/mandate_imports` | [`MandateImportsApi::post()`](../src/Api/MandateImportsApi.php#L23) |
| Get a mandate import | GET | `/mandate_imports/{mandate_import_id}` | [`MandateImportsApi::getByMandateImportId()`](../src/Api/MandateImportsApi.php#L46) |
| Cancel a mandate import | POST | `/mandate_imports/{mandate_import_id}/actions/cancel` | [`MandateImports\ByMandateImportId\Actions\CancelApi::postByMandateImportId()`](../src/Api/MandateImports/ByMandateImportId/Actions/CancelApi.php#L20) |
| Submit a mandate import | POST | `/mandate_imports/{mandate_import_id}/actions/submit` | [`MandateImports\ByMandateImportId\Actions\SubmitApi::postByMandateImportId()`](../src/Api/MandateImports/ByMandateImportId/Actions/SubmitApi.php#L20) |
| Create a mandate PDF | POST | `/mandate_pdfs` | [`MandatePdfsApi::post()`](../src/Api/MandatePdfsApi.php#L17) |
| List mandates | GET | `/mandates` | [`MandatesApi::get()`](../src/Api/MandatesApi.php#L33) |
| Create a mandate | POST | `/mandates` | [`MandatesApi::post()`](../src/Api/MandatesApi.php#L55) |
| Get a single mandate | GET | `/mandates/{mandate_id}` | [`MandatesApi::getByMandateId()`](../src/Api/MandatesApi.php#L78) |
| Update a mandate | PUT | `/mandates/{mandate_id}` | [`MandatesApi::putByMandateId()`](../src/Api/MandatesApi.php#L100) |
| Cancel a mandate | POST | `/mandates/{mandate_id}/actions/cancel` | [`Mandates\ByMandateId\Actions\CancelApi::postByMandateId()`](../src/Api/Mandates/ByMandateId/Actions/CancelApi.php#L20) |
| Reinstate a mandate | POST | `/mandates/{mandate_id}/actions/reinstate` | [`Mandates\ByMandateId\Actions\ReinstateApi::postByMandateId()`](../src/Api/Mandates/ByMandateId/Actions/ReinstateApi.php#L20) |
| List negative balance limits | GET | `/negative_balance_limits` | [`NegativeBalanceLimitsApi::get()`](../src/Api/NegativeBalanceLimitsApi.php#L17) |
| List outbound payment import entries | GET | `/outbound_payment_import_entries` | [`OutboundPaymentImportEntriesApi::get()`](../src/Api/OutboundPaymentImportEntriesApi.php#L19) |
| List outbound payment imports | GET | `/outbound_payment_imports` | [`OutboundPaymentImportsApi::get()`](../src/Api/OutboundPaymentImportsApi.php#L30) |
| Create an outbound payment import | POST | `/outbound_payment_imports` | [`OutboundPaymentImportsApi::post()`](../src/Api/OutboundPaymentImportsApi.php#L52) |
| Get an outbound payment import | GET | `/outbound_payment_imports/{outbound_payment_import_id}` | [`OutboundPaymentImportsApi::getByOutboundPaymentImportId()`](../src/Api/OutboundPaymentImportsApi.php#L75) |
| List outbound payments | GET | `/outbound_payments` | [`OutboundPaymentsApi::get()`](../src/Api/OutboundPaymentsApi.php#L35) |
| Create an outbound payment | POST | `/outbound_payments` | [`OutboundPaymentsApi::post()`](../src/Api/OutboundPaymentsApi.php#L57) |
| Outbound payment statistics | GET | `/outbound_payments/stats` | [`OutboundPayments\StatsApi::get()`](../src/Api/OutboundPayments/StatsApi.php#L16) |
| Create a withdrawal outbound payment | POST | `/outbound_payments/withdrawal` | [`OutboundPayments\WithdrawalApi::post()`](../src/Api/OutboundPayments/WithdrawalApi.php#L19) |
| Get an outbound payment | GET | `/outbound_payments/{outbound_payment_id}` | [`OutboundPaymentsApi::getByOutboundPaymentId()`](../src/Api/OutboundPaymentsApi.php#L80) |
| Update an outbound payment | PUT | `/outbound_payments/{outbound_payment_id}` | [`OutboundPaymentsApi::putByOutboundPaymentId()`](../src/Api/OutboundPaymentsApi.php#L102) |
| Approve an outbound payment | POST | `/outbound_payments/{outbound_payment_id}/actions/approve` | [`OutboundPayments\ByOutboundPaymentId\Actions\ApproveApi::postByOutboundPaymentId()`](../src/Api/OutboundPayments/ByOutboundPaymentId/Actions/ApproveApi.php#L20) |
| Cancel an outbound payment | POST | `/outbound_payments/{outbound_payment_id}/actions/cancel` | [`OutboundPayments\ByOutboundPaymentId\Actions\CancelApi::postByOutboundPaymentId()`](../src/Api/OutboundPayments/ByOutboundPaymentId/Actions/CancelApi.php#L20) |
| Create a Payer Authorisation | POST | `/payer_authorisations` | [`PayerAuthorisationsApi::post()`](../src/Api/PayerAuthorisationsApi.php#L28) |
| Get a single Payer Authorisation | GET | `/payer_authorisations/{payer_authorisation_id}` | [`PayerAuthorisationsApi::getByPayerAuthorisationId()`](../src/Api/PayerAuthorisationsApi.php#L51) |
| Update a Payer Authorisation | PUT | `/payer_authorisations/{payer_authorisation_id}` | [`PayerAuthorisationsApi::putByPayerAuthorisationId()`](../src/Api/PayerAuthorisationsApi.php#L73) |
| Confirm a Payer Authorisation | POST | `/payer_authorisations/{payer_authorisation_id}/actions/confirm` | [`PayerAuthorisations\ByPayerAuthorisationId\Actions\ConfirmApi::postByPayerAuthorisationId()`](../src/Api/PayerAuthorisations/ByPayerAuthorisationId/Actions/ConfirmApi.php#L19) |
| Submit a Payer Authorisation | POST | `/payer_authorisations/{payer_authorisation_id}/actions/submit` | [`PayerAuthorisations\ByPayerAuthorisationId\Actions\SubmitApi::postByPayerAuthorisationId()`](../src/Api/PayerAuthorisations/ByPayerAuthorisationId/Actions/SubmitApi.php#L19) |
| Get a single payment account transaction | GET | `/payment_account_transactions/{payment_account_transaction_id}` | [`PaymentAccountTransactionsApi::getByPaymentAccountTransactionId()`](../src/Api/PaymentAccountTransactionsApi.php#L19) |
| List payment accounts | GET | `/payment_accounts` | [`PaymentAccountsApi::get()`](../src/Api/PaymentAccountsApi.php#L23) |
| Get a single payment account details | GET | `/payment_accounts/{payment_account_id}` | [`PaymentAccountsApi::getByPaymentAccountId()`](../src/Api/PaymentAccountsApi.php#L45) |
| List payment account transactions | GET | `/payment_accounts/{payment_account_transaction_id}/transactions` | [`PaymentAccounts\ByPaymentAccountTransactionId\TransactionsApi::getByPaymentAccountTransactionId()`](../src/Api/PaymentAccounts/ByPaymentAccountTransactionId/TransactionsApi.php#L20) |
| List payments | GET | `/payments` | [`PaymentsApi::get()`](../src/Api/PaymentsApi.php#L33) |
| Create a payment | POST | `/payments` | [`PaymentsApi::post()`](../src/Api/PaymentsApi.php#L55) |
| Get a single payment | GET | `/payments/{payment_id}` | [`PaymentsApi::getByPaymentId()`](../src/Api/PaymentsApi.php#L78) |
| Update a payment | PUT | `/payments/{payment_id}` | [`PaymentsApi::putByPaymentId()`](../src/Api/PaymentsApi.php#L100) |
| Cancel a payment | POST | `/payments/{payment_id}/actions/cancel` | [`Payments\ByPaymentId\Actions\CancelApi::postByPaymentId()`](../src/Api/Payments/ByPaymentId/Actions/CancelApi.php#L20) |
| Retry a payment | POST | `/payments/{payment_id}/actions/retry` | [`Payments\ByPaymentId\Actions\RetryApi::postByPaymentId()`](../src/Api/Payments/ByPaymentId/Actions/RetryApi.php#L20) |
| Get all payout items in a single payout | GET | `/payout_items` | [`PayoutItemsApi::get()`](../src/Api/PayoutItemsApi.php#L17) |
| List payouts | GET | `/payouts` | [`PayoutsApi::get()`](../src/Api/PayoutsApi.php#L28) |
| Get a single payout | GET | `/payouts/{payout_id}` | [`PayoutsApi::getByPayoutId()`](../src/Api/PayoutsApi.php#L50) |
| Update a payout | PUT | `/payouts/{payout_id}` | [`PayoutsApi::putByPayoutId()`](../src/Api/PayoutsApi.php#L72) |
| Create a redirect flow | POST | `/redirect_flows` | [`RedirectFlowsApi::post()`](../src/Api/RedirectFlowsApi.php#L23) |
| Get a single redirect flow | GET | `/redirect_flows/{redirect_flow_id}` | [`RedirectFlowsApi::getByRedirectFlowId()`](../src/Api/RedirectFlowsApi.php#L46) |
| Complete a redirect flow | POST | `/redirect_flows/{redirect_flow_id}/actions/complete` | [`RedirectFlows\ByRedirectFlowId\Actions\CompleteApi::postByRedirectFlowId()`](../src/Api/RedirectFlows/ByRedirectFlowId/Actions/CompleteApi.php#L20) |
| List refunds | GET | `/refunds` | [`RefundsApi::get()`](../src/Api/RefundsApi.php#L33) |
| Create a refund | POST | `/refunds` | [`RefundsApi::post()`](../src/Api/RefundsApi.php#L55) |
| Get a single refund | GET | `/refunds/{refund_id}` | [`RefundsApi::getByRefundId()`](../src/Api/RefundsApi.php#L78) |
| Update a refund | PUT | `/refunds/{refund_id}` | [`RefundsApi::putByRefundId()`](../src/Api/RefundsApi.php#L100) |
| Simulate a scenario | POST | `/scenario_simulators/{scenario_simulator_id}/actions/run` | [`ScenarioSimulators\ByScenarioSimulatorId\Actions\RunApi::postByScenarioSimulatorId()`](../src/Api/ScenarioSimulators/ByScenarioSimulatorId/Actions/RunApi.php#L20) |
| List scheme identifiers | GET | `/scheme_identifiers` | [`SchemeIdentifiersApi::get()`](../src/Api/SchemeIdentifiersApi.php#L28) |
| Create a scheme identifier | POST | `/scheme_identifiers` | [`SchemeIdentifiersApi::post()`](../src/Api/SchemeIdentifiersApi.php#L50) |
| Get a single scheme identifier | GET | `/scheme_identifiers/{scheme_identifier_id}` | [`SchemeIdentifiersApi::getBySchemeIdentifierId()`](../src/Api/SchemeIdentifiersApi.php#L73) |
| List subscriptions | GET | `/subscriptions` | [`SubscriptionsApi::get()`](../src/Api/SubscriptionsApi.php#L33) |
| Create a subscription | POST | `/subscriptions` | [`SubscriptionsApi::post()`](../src/Api/SubscriptionsApi.php#L55) |
| Get a single subscription | GET | `/subscriptions/{subscription_id}` | [`SubscriptionsApi::getBySubscriptionId()`](../src/Api/SubscriptionsApi.php#L78) |
| Update a subscription | PUT | `/subscriptions/{subscription_id}` | [`SubscriptionsApi::putBySubscriptionId()`](../src/Api/SubscriptionsApi.php#L100) |
| Cancel a subscription | POST | `/subscriptions/{subscription_id}/actions/cancel` | [`Subscriptions\BySubscriptionId\Actions\CancelApi::postBySubscriptionId()`](../src/Api/Subscriptions/BySubscriptionId/Actions/CancelApi.php#L20) |
| Pause a subscription | POST | `/subscriptions/{subscription_id}/actions/pause` | [`Subscriptions\BySubscriptionId\Actions\PauseApi::postBySubscriptionId()`](../src/Api/Subscriptions/BySubscriptionId/Actions/PauseApi.php#L20) |
| Resume a subscription | POST | `/subscriptions/{subscription_id}/actions/resume` | [`Subscriptions\BySubscriptionId\Actions\ResumeApi::postBySubscriptionId()`](../src/Api/Subscriptions/BySubscriptionId/Actions/ResumeApi.php#L20) |
| List tax rates | GET | `/tax_rates` | [`TaxRatesApi::get()`](../src/Api/TaxRatesApi.php#L23) |
| Get a single tax rate | GET | `/tax_rates/{tax_rate_id}` | [`TaxRatesApi::getByTaxRateId()`](../src/Api/TaxRatesApi.php#L45) |
| Get updated customer bank details | GET | `/transferred_mandates/{mandate_id}` | [`TransferredMandatesApi::getByMandateId()`](../src/Api/TransferredMandatesApi.php#L19) |
| List verification details | GET | `/verification_details` | [`VerificationDetailsApi::get()`](../src/Api/VerificationDetailsApi.php#L22) |
| Create a verification detail | POST | `/verification_details` | [`VerificationDetailsApi::post()`](../src/Api/VerificationDetailsApi.php#L44) |
| List webhooks | GET | `/webhooks` | [`WebhooksApi::get()`](../src/Api/WebhooksApi.php#L23) |
| Get a single webhook | GET | `/webhooks/{webhook_id}` | [`WebhooksApi::getByWebhookId()`](../src/Api/WebhooksApi.php#L45) |
| Retry a webhook | POST | `/webhooks/{webhook_id}/actions/retry` | [`Webhooks\ByWebhookId\Actions\RetryApi::postByWebhookId()`](../src/Api/Webhooks/ByWebhookId/Actions/RetryApi.php#L19) |
