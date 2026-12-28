<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TransferredMandateSingleResourceResponse extends DTO
{
    public TransferredMandate $transferred_mandates;
}
