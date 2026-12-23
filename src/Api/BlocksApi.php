<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BlockMultiResourceResponse, BlockSingleResourceResponse, CreateBlockBody, CreateBlockResponse400,
    CreateBlockResponse401, CreateBlockResponse404, CreateBlockResponse422, CreateBlockResponse500,
    GetBlocksResponse400, GetBlocksResponse401, GetBlocksResponse404, GetBlocksResponse422, GetBlocksResponse500,
    ListBlockResponse400, ListBlockResponse401, ListBlockResponse404, ListBlockResponse422, ListBlockResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListBlockQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BlocksApi extends GoCardlessSDK
{
    public static function get(
        ?ListBlockQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BlockMultiResourceResponse {
        /** @var BlockMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/blocks',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BlockMultiResourceResponse::class, 400 => ListBlockResponse400::class, 401 => ListBlockResponse401::class, 404 => ListBlockResponse404::class, 422 => ListBlockResponse422::class, 500 => ListBlockResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateBlockBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BlockSingleResourceResponse {
        /** @var BlockSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/blocks',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BlockSingleResourceResponse::class, 400 => CreateBlockResponse400::class, 401 => CreateBlockResponse401::class, 404 => CreateBlockResponse404::class, 422 => CreateBlockResponse422::class, 500 => CreateBlockResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBlockId(
        string $block_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BlockSingleResourceResponse {
        /** @var BlockSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/blocks/{block_id}',
            path: new UriParams(['block_id' => $block_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BlockSingleResourceResponse::class, 400 => GetBlocksResponse400::class, 401 => GetBlocksResponse401::class, 404 => GetBlocksResponse404::class, 422 => GetBlocksResponse422::class, 500 => GetBlocksResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
