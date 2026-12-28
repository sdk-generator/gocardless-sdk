<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\Blocks;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BlockMultiResourceResponse;
use \GoCardlessSDK\DTOs\Blocks\BlockByRef\Post;
use \GoCardlessSDK\DTOs\Blocks\BlockByRef\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\Blocks\BlockByRef\Post as BlockByRefPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BlockByRefApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        BlockByRefPost $headers = new BlockByRefPost(),
        ?Connector $connector = null,
    ): BlockMultiResourceResponse {
        /** @var BlockMultiResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/blocks/block_by_ref',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BlockMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
