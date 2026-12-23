<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MandatePdfSingleResourceResponse extends DTO
{
    public MandatePdf $mandate_pdfs;
}
