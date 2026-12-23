<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Creditors\ByCreditorId\Put\Creditors;

use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public ?string $default_aud_payout_account;

    public ?string $default_cad_payout_account;

    public ?string $default_dkk_payout_account;

    public ?string $default_eur_payout_account;

    public ?string $default_gbp_payout_account;

    public ?string $default_nzd_payout_account;

    public ?string $default_sek_payout_account;

    public ?string $default_usd_payout_account;
}
