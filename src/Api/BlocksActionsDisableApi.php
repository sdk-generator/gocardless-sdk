<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BlockSingleResourceResponse, DisableBlockResponse400, DisableBlockResponse401, DisableBlockResponse404,
    DisableBlockResponse422, DisableBlockResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BlocksActionsDisableApi extends GoCardlessSDK
{
    public static function postByBlockId(
        string $block_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BlockSingleResourceResponse {
        /** @var BlockSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/blocks/{block_id}/actions/disable',
            path: new UriParams(['block_id' => $block_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BlockSingleResourceResponse::class, 400 => DisableBlockResponse400::class, 401 => DisableBlockResponse401::class, 404 => DisableBlockResponse404::class, 422 => DisableBlockResponse422::class, 500 => DisableBlockResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
