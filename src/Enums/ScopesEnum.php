<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Used by:
 * - billing_request_account_information_request.ScopesItem
 * - BillingRequests.Post.Billing_requests.Account_information_request.ScopesItem
 */
enum ScopesEnum: string
{
    case AccountVerification = 'account_verification';
}
