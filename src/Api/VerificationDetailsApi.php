<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateVerificationDetailBody, CreateVerificationDetailResponse400, CreateVerificationDetailResponse401,
    CreateVerificationDetailResponse404, CreateVerificationDetailResponse422, CreateVerificationDetailResponse500,
    ListVerificationDetailResponse400, ListVerificationDetailResponse401, ListVerificationDetailResponse404,
    ListVerificationDetailResponse422, ListVerificationDetailResponse500, VerificationDetailMultiResourceResponse,
    VerificationDetailSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListVerificationDetailQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VerificationDetailsApi extends GoCardlessSDK
{
    public static function get(
        ListVerificationDetailQuery $query,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): VerificationDetailMultiResourceResponse {
        /** @var VerificationDetailMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/verification_details',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => VerificationDetailMultiResourceResponse::class, 400 => ListVerificationDetailResponse400::class, 401 => ListVerificationDetailResponse401::class, 404 => ListVerificationDetailResponse404::class, 422 => ListVerificationDetailResponse422::class, 500 => ListVerificationDetailResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateVerificationDetailBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): VerificationDetailSingleResourceResponse {
        /** @var VerificationDetailSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/verification_details',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => VerificationDetailSingleResourceResponse::class, 400 => CreateVerificationDetailResponse400::class, 401 => CreateVerificationDetailResponse401::class, 404 => CreateVerificationDetailResponse404::class, 422 => CreateVerificationDetailResponse422::class, 500 => CreateVerificationDetailResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
