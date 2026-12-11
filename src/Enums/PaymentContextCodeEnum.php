<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums;

/**
 * Specifies the context or scenario in which the payment is being made. Defines whether the payment is for advance/arrears billing, point of sale transactions, ecommerce, or account transfers. This helps banks and payment processors understand the payment scenario and apply appropriate processing rules and risk controls.
 *
 * Used by:
 * - billing_request_payment_context_code
 */
enum PaymentContextCodeEnum: string
{
    case BillingGoodsAndServicesInAdvance = 'billing_goods_and_services_in_advance';
    case BillingGoodsAndServicesInArrears = 'billing_goods_and_services_in_arrears';
    case EcommerceMerchantInitiatedPayment = 'ecommerce_merchant_initiated_payment';
    case FaceToFacePointOfSale = 'face_to_face_point_of_sale';
    case TransferToSelf = 'transfer_to_self';
    case TransferToThirdParty = 'transfer_to_third_party';
}
