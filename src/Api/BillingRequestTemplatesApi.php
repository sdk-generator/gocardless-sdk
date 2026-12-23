<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestTemplateMultiResourceResponse, BillingRequestTemplateSingleResourceResponse,
    CreateBillingRequestTemplateBody, CreateBillingRequestTemplateResponse400, CreateBillingRequestTemplateResponse401,
    CreateBillingRequestTemplateResponse404, CreateBillingRequestTemplateResponse422,
    CreateBillingRequestTemplateResponse500, GetBillingRequestTemplatesResponse400,
    GetBillingRequestTemplatesResponse401, GetBillingRequestTemplatesResponse404, GetBillingRequestTemplatesResponse422,
    GetBillingRequestTemplatesResponse500, ListBillingRequestTemplateResponse400, ListBillingRequestTemplateResponse401,
    ListBillingRequestTemplateResponse404, ListBillingRequestTemplateResponse422, ListBillingRequestTemplateResponse500,
    UpdateBillingRequestTemplatesBody, UpdateBillingRequestTemplatesResponse400,
    UpdateBillingRequestTemplatesResponse401, UpdateBillingRequestTemplatesResponse404,
    UpdateBillingRequestTemplatesResponse422, UpdateBillingRequestTemplatesResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListBillingRequestTemplateQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestTemplatesApi extends GoCardlessSDK
{
    public static function get(
        ?ListBillingRequestTemplateQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestTemplateMultiResourceResponse {
        /** @var BillingRequestTemplateMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/billing_request_templates',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestTemplateMultiResourceResponse::class, 400 => ListBillingRequestTemplateResponse400::class, 401 => ListBillingRequestTemplateResponse401::class, 404 => ListBillingRequestTemplateResponse404::class, 422 => ListBillingRequestTemplateResponse422::class, 500 => ListBillingRequestTemplateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateBillingRequestTemplateBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestTemplateSingleResourceResponse {
        /** @var BillingRequestTemplateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_request_templates',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BillingRequestTemplateSingleResourceResponse::class, 400 => CreateBillingRequestTemplateResponse400::class, 401 => CreateBillingRequestTemplateResponse401::class, 404 => CreateBillingRequestTemplateResponse404::class, 422 => CreateBillingRequestTemplateResponse422::class, 500 => CreateBillingRequestTemplateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBillingRequestTemplateId(
        string $billing_request_template_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestTemplateSingleResourceResponse {
        /** @var BillingRequestTemplateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/billing_request_templates/{billing_request_template_id}',
            path: new UriParams(['billing_request_template_id' => $billing_request_template_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestTemplateSingleResourceResponse::class, 400 => GetBillingRequestTemplatesResponse400::class, 401 => GetBillingRequestTemplatesResponse401::class, 404 => GetBillingRequestTemplatesResponse404::class, 422 => GetBillingRequestTemplatesResponse422::class, 500 => GetBillingRequestTemplatesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByBillingRequestTemplateId(
        string $billing_request_template_id,
        UpdateBillingRequestTemplatesBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestTemplateSingleResourceResponse {
        /** @var BillingRequestTemplateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/billing_request_templates/{billing_request_template_id}',
            path: new UriParams(['billing_request_template_id' => $billing_request_template_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestTemplateSingleResourceResponse::class, 400 => UpdateBillingRequestTemplatesResponse400::class, 401 => UpdateBillingRequestTemplatesResponse401::class, 404 => UpdateBillingRequestTemplatesResponse404::class, 422 => UpdateBillingRequestTemplatesResponse422::class, 500 => UpdateBillingRequestTemplatesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
