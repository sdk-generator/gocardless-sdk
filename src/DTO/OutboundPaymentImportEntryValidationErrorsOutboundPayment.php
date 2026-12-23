<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\Strings;
use \GoCardlessSDK\Enums\OutboundPaymentScheme;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntryValidationErrorsOutboundPayment extends DTO
{
    public Strings $amount;

    public Strings $recipient_bank_account;

    public Strings $reference;

    public OutboundPaymentScheme $scheme;
}
