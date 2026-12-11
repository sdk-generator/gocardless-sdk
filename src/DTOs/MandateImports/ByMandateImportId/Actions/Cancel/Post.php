<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandateImports\ByMandateImportId\Actions\Cancel;

final class Post extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'mandate_imports' => [
            'maxProperties' => 0,
        ],
    ];

    public \stdClass $mandate_imports {
        set {
            $this->assigning('mandate_imports', $value);
            $this->mandate_imports = $value;
        }
    }
}
