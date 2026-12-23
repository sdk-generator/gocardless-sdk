<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PayerThemeSingleResourceResponse extends DTO
{
    public PayerTheme $payer_themes;
}
