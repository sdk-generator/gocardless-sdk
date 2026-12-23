<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PayerThemeSingleResourceResponse extends DTO
{
    public PayerTheme $payer_themes;
}
