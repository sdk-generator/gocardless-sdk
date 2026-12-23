<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class Webhook extends DTO
{
    public string $created_at;

    public string $id;

    public bool $is_test;

    public string $request_body;

    public stdClass $request_headers;

    public ?string $response_body;

    public ?bool $response_body_truncated;

    public ?int $response_code;

    public ?stdClass $response_headers;

    public ?bool $response_headers_content_truncated;

    public ?bool $response_headers_count_truncated;

    public bool $successful;

    public string $url;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
