<?php

declare(strict_types=1);

namespace App\PaymentProvider\Shift4\HttpClient\CardToken;

final readonly class Shift4CardTokenClient implements Shift4CardTokenClientInterface
{
    public function request(
        string $cardNumber,
        int $expiryMonth,
        int $expiryYear,
        string $cvv,
    ): Shift4CardTokenDto {
        return new Shift4CardTokenDto('tok_DKNJESBoTi2TP3QwzTyJby4W');
    }
}
