<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{BillingRequestTemplateMultiResourceResponse, BillingRequestTemplateSingleResourceResponse};
use \GoCardlessSDK\DTOs\BillingRequestTemplates\Post;
use \GoCardlessSDK\DTOs\BillingRequestTemplates\ByBillingRequestTemplateId\Put;
use \GoCardlessSDK\DTOs\BillingRequestTemplates\ByBillingRequestTemplateId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\BillingRequestTemplates\ByBillingRequestTemplateId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\BillingRequestTemplates\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\BillingRequestTemplates\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\BillingRequestTemplates\{
    Get as BillingRequestTemplatesGet, Post as BillingRequestTemplatesPost
};
use \GoCardlessSDK\Headers\BillingRequestTemplates\ByBillingRequestTemplateId\{
    Get as ByBillingRequestTemplateIdGet, Put as ByBillingRequestTemplateIdPut
};
use \GoCardlessSDK\Query\BillingRequestTemplates\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestTemplatesApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        BillingRequestTemplatesGet $headers = new BillingRequestTemplatesGet(),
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
            responses: [200 => BillingRequestTemplateMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        BillingRequestTemplatesPost $headers = new BillingRequestTemplatesPost(),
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
            responses: [201 => BillingRequestTemplateSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBillingRequestTemplateId(
        string $billing_request_template_id,
        ByBillingRequestTemplateIdGet $headers = new ByBillingRequestTemplateIdGet(),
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
            responses: [200 => BillingRequestTemplateSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByBillingRequestTemplateId(
        string $billing_request_template_id,
        Put|null $body = null,
        ByBillingRequestTemplateIdPut $headers = new ByBillingRequestTemplateIdPut(),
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
            responses: [200 => BillingRequestTemplateSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
