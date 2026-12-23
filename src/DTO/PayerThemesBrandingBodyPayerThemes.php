<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PayerThemesBrandingBodyPayerThemes extends DTO
{
    public string $button_background_colour;

    public string $content_box_border_colour;

    public string $header_background_colour;

    public string $link_text_colour;

    public PayerThemesBrandingBodyPayerThemesLinks $links;
}
