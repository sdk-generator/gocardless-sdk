<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    PayerThemeSingleResourceResponse, PayerThemesBrandingBody, PayerThemesBrandingResponse400,
    PayerThemesBrandingResponse401, PayerThemesBrandingResponse404, PayerThemesBrandingResponse422,
    PayerThemesBrandingResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BrandingPayerThemesApi extends GoCardlessSDK
{
    public static function post(
        PayerThemesBrandingBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PayerThemeSingleResourceResponse {
        /** @var PayerThemeSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/branding/payer_themes',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => PayerThemeSingleResourceResponse::class, 400 => PayerThemesBrandingResponse400::class, 401 => PayerThemesBrandingResponse401::class, 404 => PayerThemesBrandingResponse404::class, 422 => PayerThemesBrandingResponse422::class, 500 => PayerThemesBrandingResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
