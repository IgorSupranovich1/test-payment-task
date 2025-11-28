<?php

declare(strict_types=1);

namespace App\Response\Charge;

final readonly class CreateChargeResponse
{
    public function __construct(
        public string $transactionId,
        public CreateChargeResponseStatus $status,
        public float $amount,
        public string $currency,
    ) {
    }
}
