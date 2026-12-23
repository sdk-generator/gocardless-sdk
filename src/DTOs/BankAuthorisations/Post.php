<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BankAuthorisations;

use \GoCardlessSDK\DTOs\BankAuthorisations\Post\BankAuthorisations;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BankAuthorisations $bank_authorisations;
}
