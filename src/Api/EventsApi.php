<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{EventMultiResourceResponse, EventSingleResourceResponse};
use \GoCardlessSDK\DTOs\Events\ByEventId\Get\{
    Response400 as Response4002, Response401 as Response4012, Response404 as Response4042, Response422 as Response4222,
    Response500 as Response5002
};
use \GoCardlessSDK\DTOs\Events\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListEventQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class EventsApi extends GoCardlessSDK
{
    public static function get(
        ?ListEventQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): EventMultiResourceResponse {
        /** @var EventMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/events',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => EventMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByEventId(
        string $event_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): EventSingleResourceResponse {
        /** @var EventSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/events/{event_id}',
            path: new UriParams(['event_id' => $event_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => EventSingleResourceResponse::class, 400 => Response4002::class, 401 => Response4012::class, 404 => Response4042::class, 422 => Response4222::class, 500 => Response5002::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
