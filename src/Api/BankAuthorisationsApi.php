<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BankAuthorisationSingleResourceResponse;
use \GoCardlessSDK\DTOs\BankAuthorisations\Post;
use \GoCardlessSDK\DTOs\BankAuthorisations\ByBankAuthorisationId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\BankAuthorisations\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\BankAuthorisations\Post as BankAuthorisationsPost;
use \GoCardlessSDK\Headers\BankAuthorisations\ByBankAuthorisationId\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BankAuthorisationsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        BankAuthorisationsPost $headers = new BankAuthorisationsPost(),
        ?Connector $connector = null,
    ): BankAuthorisationSingleResourceResponse {
        /** @var BankAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/bank_authorisations',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BankAuthorisationSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBankAuthorisationId(
        string $bank_authorisation_id,
        Get $headers = new Get(),
        ?Connector $connector = null,
    ): BankAuthorisationSingleResourceResponse {
        /** @var BankAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/bank_authorisations/{bank_authorisation_id}',
            path: new UriParams(['bank_authorisation_id' => $bank_authorisation_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BankAuthorisationSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
