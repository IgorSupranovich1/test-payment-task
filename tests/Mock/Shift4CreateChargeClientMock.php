<?php

declare(strict_types=1);

namespace App\Tests\Mock;

use App\PaymentProvider\Shift4\Enum\Shift4CreateChargeStatus;
use App\PaymentProvider\Shift4\HttpClient\Charge\Shift4CreateChargeClientInterface;
use App\PaymentProvider\Shift4\HttpClient\Charge\Shift4CreateChargeResponse;

final class Shift4CreateChargeClientMock implements Shift4CreateChargeClientInterface
{
    public function __construct(private Shift4CreateChargeStatus $status = Shift4CreateChargeStatus::Successful)
    {
    }

    public function request(int $amount, string $currency, string $cardToken): Shift4CreateChargeResponse
    {
        return new Shift4CreateChargeResponse(
            transactionId: 'testSuccess',
            status: $this->status,
            amount: 25.99,
            currency: 'USD',
        );
    }

    public function addResponseStatus(Shift4CreateChargeStatus $status): void
    {
        $this->status = $status;
    }
}
