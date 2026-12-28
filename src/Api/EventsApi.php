<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{EventMultiResourceResponse, EventSingleResourceResponse};
use \GoCardlessSDK\DTOs\Events\ByEventId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Events\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\Events\Get as EventsGet;
use \GoCardlessSDK\Headers\Events\ByEventId\Get as ByEventIdGet;
use \GoCardlessSDK\Query\Events\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class EventsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        EventsGet $headers = new EventsGet(),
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
        ByEventIdGet $headers = new ByEventIdGet(),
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
            responses: [200 => EventSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
