<?php

declare(strict_types=1);

namespace App\PaymentProvider\Shift4\HttpClient\CardToken;

interface Shift4CardTokenClientInterface
{
    public function request(string $cardNumber, int $expiryMonth, int $expiryYear, string $cvv): Shift4CardTokenDto;
}
