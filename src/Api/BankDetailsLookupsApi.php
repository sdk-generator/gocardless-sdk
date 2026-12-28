<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BankDetailsLookupSingleResourceResponse;
use \GoCardlessSDK\DTOs\BankDetailsLookups\Post;
use \GoCardlessSDK\DTOs\BankDetailsLookups\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\BankDetailsLookups\Post as BankDetailsLookupsPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BankDetailsLookupsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        BankDetailsLookupsPost $headers = new BankDetailsLookupsPost(),
        ?Connector $connector = null,
    ): BankDetailsLookupSingleResourceResponse {
        /** @var BankDetailsLookupSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/bank_details_lookups',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BankDetailsLookupSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
