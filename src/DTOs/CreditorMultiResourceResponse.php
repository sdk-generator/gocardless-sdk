<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CreditorMultiResourceResponseCreditors;
use \SDKRuntime\Models\DTO;

final class CreditorMultiResourceResponse extends DTO
{
    public CreditorMultiResourceResponseCreditors $creditors;

    public CreditorPaginationMeta $meta;
}
