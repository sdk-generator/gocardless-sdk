<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PayerThemesBrandingBody extends DTO
{
    public PayerThemesBrandingBodyPayerThemes $payer_themes;
}
