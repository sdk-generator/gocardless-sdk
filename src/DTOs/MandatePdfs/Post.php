<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandatePdfs;

use \GoCardlessSDK\DTOs\MandatePdfs\Post\MandatePdfs;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public MandatePdfs $mandate_pdfs;
}
