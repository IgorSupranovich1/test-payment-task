<?php

declare(strict_types=1);

namespace App\PaymentProvider\Shift4\HttpClient\CardToken;

final readonly class Shift4CardTokenDto
{
    public function __construct(public string $token)
    {
    }
}
