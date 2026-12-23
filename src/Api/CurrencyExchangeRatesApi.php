<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CurrencyExchangeRateMultiResourceResponse, ListCurrencyExchangeRateResponse400, ListCurrencyExchangeRateResponse401,
    ListCurrencyExchangeRateResponse404, ListCurrencyExchangeRateResponse422, ListCurrencyExchangeRateResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListCurrencyExchangeRateQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CurrencyExchangeRatesApi extends GoCardlessSDK
{
    public static function get(
        ?ListCurrencyExchangeRateQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CurrencyExchangeRateMultiResourceResponse {
        /** @var CurrencyExchangeRateMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/currency_exchange_rates',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CurrencyExchangeRateMultiResourceResponse::class, 400 => ListCurrencyExchangeRateResponse400::class, 401 => ListCurrencyExchangeRateResponse401::class, 404 => ListCurrencyExchangeRateResponse404::class, 422 => ListCurrencyExchangeRateResponse422::class, 500 => ListCurrencyExchangeRateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
