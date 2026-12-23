<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    LogoSingleResourceResponse, LogosBrandingBody, LogosBrandingResponse400, LogosBrandingResponse401,
    LogosBrandingResponse404, LogosBrandingResponse422, LogosBrandingResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BrandingLogosApi extends GoCardlessSDK
{
    public static function post(
        LogosBrandingBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): LogoSingleResourceResponse {
        /** @var LogoSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/branding/logos',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => LogoSingleResourceResponse::class, 400 => LogosBrandingResponse400::class, 401 => LogosBrandingResponse401::class, 404 => LogosBrandingResponse404::class, 422 => LogosBrandingResponse422::class, 500 => LogosBrandingResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
