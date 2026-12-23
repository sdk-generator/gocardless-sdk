<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetTaxRatesResponse400, GetTaxRatesResponse401, GetTaxRatesResponse404, GetTaxRatesResponse422,
    GetTaxRatesResponse500, ListTaxRateResponse400, ListTaxRateResponse401, ListTaxRateResponse404,
    ListTaxRateResponse422, ListTaxRateResponse500, TaxRateMultiResourceResponse, TaxRateSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListTaxRateQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TaxRatesApi extends GoCardlessSDK
{
    public static function get(
        ?ListTaxRateQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => TaxRateMultiResourceResponse::class, 400 => ListTaxRateResponse400::class, 401 => ListTaxRateResponse401::class, 404 => ListTaxRateResponse404::class, 422 => ListTaxRateResponse422::class, 500 => ListTaxRateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByTaxRateId(
        string $tax_rate_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => TaxRateSingleResourceResponse::class, 400 => GetTaxRatesResponse400::class, 401 => GetTaxRatesResponse401::class, 404 => GetTaxRatesResponse404::class, 422 => GetTaxRatesResponse422::class, 500 => GetTaxRatesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
