<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CreditorArray;
use \SDKRuntime\Models\DTO;

final class CreditorMultiResourceResponse extends DTO
{
    public CreditorArray $creditors;

    public CreditorPaginationMeta $meta;
}
