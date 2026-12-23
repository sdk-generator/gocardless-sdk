<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{BillingRequestTemplateMultiResourceResponse, BillingRequestTemplateSingleResourceResponse};
use \GoCardlessSDK\DTOs\BillingRequestTemplates\Post;
use \GoCardlessSDK\DTOs\BillingRequestTemplates\ByBillingRequestTemplateId\Put;
use \GoCardlessSDK\DTOs\BillingRequestTemplates\ByBillingRequestTemplateId\Get\{
    Response400 as Response4003, Response401 as Response4013, Response404 as Response4043, Response422 as Response4223,
    Response500 as Response5003
};
use \GoCardlessSDK\DTOs\BillingRequestTemplates\ByBillingRequestTemplateId\Put\{
    Response400 as Response4004, Response401 as Response4014, Response404 as Response4044, Response422 as Response4224,
    Response500 as Response5004
};
use \GoCardlessSDK\DTOs\BillingRequestTemplates\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\BillingRequestTemplates\Post\{
    Response400 as Response4002, Response401 as Response4012, Response404 as Response4042, Response422 as Response4222,
    Response500 as Response5002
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
            responses: [200 => BillingRequestTemplateMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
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
            responses: [201 => BillingRequestTemplateSingleResourceResponse::class, 400 => Response4002::class, 401 => Response4012::class, 404 => Response4042::class, 422 => Response4222::class, 500 => Response5002::class],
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
            responses: [200 => BillingRequestTemplateSingleResourceResponse::class, 400 => Response4003::class, 401 => Response4013::class, 404 => Response4043::class, 422 => Response4223::class, 500 => Response5003::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByBillingRequestTemplateId(
        string $billing_request_template_id,
        Put|null $body = null,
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
            responses: [200 => BillingRequestTemplateSingleResourceResponse::class, 400 => Response4004::class, 401 => Response4014::class, 404 => Response4044::class, 422 => Response4224::class, 500 => Response5004::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
