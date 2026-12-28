<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{TaxRateMultiResourceResponse, TaxRateSingleResourceResponse};
use \GoCardlessSDK\DTOs\TaxRates\ByTaxRateId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\TaxRates\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\TaxRates\Get as TaxRatesGet;
use \GoCardlessSDK\Headers\TaxRates\ByTaxRateId\Get as ByTaxRateIdGet;
use \GoCardlessSDK\Query\TaxRates\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TaxRatesApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        TaxRatesGet $headers = new TaxRatesGet(),
        ?Connector $connector = null,
    ): TaxRateMultiResourceResponse {
        /** @var TaxRateMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/tax_rates',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TaxRateMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByTaxRateId(
        string $tax_rate_id,
        ByTaxRateIdGet $headers = new ByTaxRateIdGet(),
        ?Connector $connector = null,
    ): TaxRateSingleResourceResponse {
        /** @var TaxRateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/tax_rates/{tax_rate_id}',
            path: new UriParams(['tax_rate_id' => $tax_rate_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TaxRateSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
