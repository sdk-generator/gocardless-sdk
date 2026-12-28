<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{BlockMultiResourceResponse, BlockSingleResourceResponse};
use \GoCardlessSDK\DTOs\Blocks\Post;
use \GoCardlessSDK\DTOs\Blocks\ByBlockId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Blocks\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\Blocks\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\Blocks\{Get as BlocksGet, Post as BlocksPost};
use \GoCardlessSDK\Headers\Blocks\ByBlockId\Get as ByBlockIdGet;
use \GoCardlessSDK\Query\Blocks\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BlocksApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        BlocksGet $headers = new BlocksGet(),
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
            responses: [200 => BlockMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        BlocksPost $headers = new BlocksPost(),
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
            responses: [201 => BlockSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBlockId(
        string $block_id,
        ByBlockIdGet $headers = new ByBlockIdGet(),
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
            responses: [200 => BlockSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
