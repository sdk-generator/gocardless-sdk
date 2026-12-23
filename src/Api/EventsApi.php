<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    EventMultiResourceResponse, EventSingleResourceResponse, GetEventsResponse400, GetEventsResponse401,
    GetEventsResponse404, GetEventsResponse422, GetEventsResponse500, ListEventResponse400, ListEventResponse401,
    ListEventResponse404, ListEventResponse422, ListEventResponse500
};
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
            responses: [200 => EventMultiResourceResponse::class, 400 => ListEventResponse400::class, 401 => ListEventResponse401::class, 404 => ListEventResponse404::class, 422 => ListEventResponse422::class, 500 => ListEventResponse500::class],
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
            responses: [200 => EventSingleResourceResponse::class, 400 => GetEventsResponse400::class, 401 => GetEventsResponse401::class, 404 => GetEventsResponse404::class, 422 => GetEventsResponse422::class, 500 => GetEventsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
