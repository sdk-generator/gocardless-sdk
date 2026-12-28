<?php

declare(strict_types=1);

namespace SdkTests;

use \GoCardlessSDK\Api\Customers\ByCustomerId\DateOfBirthApi;
use \GoCardlessSDK\DTOs\CustomerSingleResourceResponse;
use \GoCardlessSDK\DTOs\Customers\ByCustomerId\DateOfBirth\Post;
use \GoCardlessSDK\Headers\Customers\ByCustomerId\DateOfBirth\Post as DateOfBirthHeaders;
use \GuzzleHttp\Psr7\Response;
use \PHPUnit\Framework\Attributes\DataProvider;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\RequestInterface;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKClient\Transport\Transport;
use \SDKRuntime\{ApiException, Connector};

final class DateOfBirthContractTest extends TestCase
{
    /** @return iterable<string, array{int}> */
    public static function successStatuses(): iterable
    {
        yield 'created' => [201];
        yield 'idempotent resubmission' => [200];
    }

    #[DataProvider('successStatuses')]
    public function testDecodesCustomerOnEachDocumentedSuccess(int $status): void
    {
        self::assertSame('CU_TEST', $this->submit($status)->customers->id);
    }

    public function testDoesNotAcceptAnUndocumentedSuccessCode(): void
    {
        $this->expectException(ApiException::class);
        $this->expectExceptionCode(202);
        $this->submit(202);
    }

    private function submit(int $status): CustomerSingleResourceResponse
    {
        $transport = $this->createMock(Transport::class);
        $transport->expects($this->once())->method('send')
            ->willReturnCallback(static function (RequestInterface $request) use ($status): Response {
                self::assertSame('POST', $request->getMethod());
                self::assertSame('https://gocardless-sdk.invalid/customers/CU_TEST/date_of_birth', (string) $request->getUri());
                self::assertSame('2015-07-06', $request->getHeaderLine('GoCardless-Version'));
                self::assertSame('Bearer dummy-test-only', $request->getHeaderLine('Authorization'));
                self::assertJsonStringEqualsJsonString(
                    '{"customers":{"date_of_birth":"1990-01-01"}}',
                    (string) $request->getBody(),
                );

                return new Response($status, ['Content-Type' => 'application/json'], '{"customers":{"id":"CU_TEST"}}');
            });

        $connector = new Connector(
            'https://gocardless-sdk.invalid',
            http_errors: true,
            transport: $transport,
            security: new Security(['bearerAuth' => new Bearer('dummy-test-only')]),
        );
        $body = Post::hydrate((object) ['customers' => (object) ['date_of_birth' => '1990-01-01']]);

        return DateOfBirthApi::postByCustomerId(
            'CU_TEST',
            $body,
            headers: new DateOfBirthHeaders(['GoCardless-Version' => '2015-07-06']),
            connector: $connector,
        );
    }
}
