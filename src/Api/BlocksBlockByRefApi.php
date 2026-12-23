<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BlockByRefBlocksBody, BlockByRefBlocksResponse400, BlockByRefBlocksResponse401, BlockByRefBlocksResponse404,
    BlockByRefBlocksResponse422, BlockByRefBlocksResponse500, BlockMultiResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BlocksBlockByRefApi extends GoCardlessSDK
{
    public static function post(
        BlockByRefBlocksBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [201 => BlockMultiResourceResponse::class, 400 => BlockByRefBlocksResponse400::class, 401 => BlockByRefBlocksResponse401::class, 404 => BlockByRefBlocksResponse404::class, 422 => BlockByRefBlocksResponse422::class, 500 => BlockByRefBlocksResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
