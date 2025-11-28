<?php

declare(strict_types=1);

namespace App\PaymentProvider\Shift4\HttpClient\Charge;

use App\PaymentProvider\Shift4\Enum\Shift4CreateChargeStatus;
use App\Service\MoneyConverter;

/**
 * @phpstan-type Shift4CreateChargeResponseArray = array{id: string, status: value-of<Shift4CreateChargeStatus>, amount: int, currency: string}
 */
final readonly class Shift4CreateChargeResponse
{
    public function __construct(
        public string $transactionId,
        public Shift4CreateChargeStatus $status,
        public float $amount,
        public string $currency,
    ) {
    }

    /**
     * @param Shift4CreateChargeResponseArray $response
     */
    public static function fromArray(array $response): self
    {
        return new self(
            transactionId: $response['id'],
            status: Shift4CreateChargeStatus::from($response['status']),
            amount: MoneyConverter::fromCents($response['amount']),
            currency: $response['currency'],
        );
    }
}
