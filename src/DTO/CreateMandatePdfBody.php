<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateMandatePdfBody extends DTO
{
    public CreateMandatePdfBodyMandatePdfs $mandate_pdfs;
}
