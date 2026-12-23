<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BlockSingleResourceResponse, EnableBlockResponse400, EnableBlockResponse401, EnableBlockResponse404,
    EnableBlockResponse422, EnableBlockResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BlocksActionsEnableApi extends GoCardlessSDK
{
    public static function postByBlockId(
        string $block_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BlockSingleResourceResponse {
        /** @var BlockSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/blocks/{block_id}/actions/enable',
            path: new UriParams(['block_id' => $block_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BlockSingleResourceResponse::class, 400 => EnableBlockResponse400::class, 401 => EnableBlockResponse401::class, 404 => EnableBlockResponse404::class, 422 => EnableBlockResponse422::class, 500 => EnableBlockResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
