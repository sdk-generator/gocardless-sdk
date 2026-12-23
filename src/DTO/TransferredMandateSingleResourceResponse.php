<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TransferredMandateSingleResourceResponse extends DTO
{
    public TransferredMandate $transferred_mandates;
}
