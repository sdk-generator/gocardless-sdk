<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * The type of the credit (positive) or debit (negative) item in the payout (inclusive of VAT if applicable). One of:
 *
 * - `payment_paid_out` (credit)
 * - `payment_failed` (debit): The payment failed to be processed.
 * - `payment_charged_back` (debit): The payment has been charged back.
 * - `payment_refunded` (debit): The payment has been refunded to the customer.
 * - `refund` (debit): A refund sent to a customer, not linked to a payment.
 * - `refund_funds_returned` (credit): The refund could not be sent to the customer, and the funds have been returned to you.
 * - `gocardless_fee` (credit/debit): The fees that GoCardless charged for a payment. In the case of a payment failure or chargeback, these will appear as credits. Will include taxes if applicable for merchants.
 * - `app_fee` (credit/debit): The optional fees that a partner may have taken for a payment. In the case of a payment failure or chargeback, these will appear as credits.
 * - `revenue_share` (credit/debit): A share of the fees that GoCardless collected which some partner integrations receive when their users take payments. Only shown in partner payouts. In the case of a payment failure or chargeback, these will appear as credits.
 * - `surcharge_fee` (credit/debit): GoCardless deducted a surcharge fee as the payment failed or was charged back, or refunded a surcharge fee as the bank or customer cancelled the chargeback. Will include taxes if applicable for merchants.
 *
 * Used by:
 * - payout_item_type
 */
enum ItemTypeEnum: string
{
    case AppFee = 'app_fee';
    case GocardlessFee = 'gocardless_fee';
    case PaymentChargedBack = 'payment_charged_back';
    case PaymentFailed = 'payment_failed';
    case PaymentPaidOut = 'payment_paid_out';
    case PaymentRefunded = 'payment_refunded';
    case Refund = 'refund';
    case RefundFundsReturned = 'refund_funds_returned';
    case RevenueShare = 'revenue_share';
    case SurchargeFee = 'surcharge_fee';
}
