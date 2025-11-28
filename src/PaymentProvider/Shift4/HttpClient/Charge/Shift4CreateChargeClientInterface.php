<?php

declare(strict_types=1);

namespace App\PaymentProvider\Shift4\HttpClient\Charge;

interface Shift4CreateChargeClientInterface
{
    public function request(int $amount, string $currency, string $cardToken): Shift4CreateChargeResponse;
}
