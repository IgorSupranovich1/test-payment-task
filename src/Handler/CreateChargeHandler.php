<?php

declare(strict_types=1);

namespace App\Handler;

use App\PaymentProvider\PaymentProviderResolver;
use App\Request\Charge\CreateChargeRequest;
use App\Response\Charge\CreateChargeResponse;

final readonly class CreateChargeHandler
{
    public function __construct(
        private PaymentProviderResolver $paymentProviderResolver,
    ) {
    }

    public function handle(CreateChargeRequest $createChargeRequest): CreateChargeResponse
    {
        $paymentProvider = $this->paymentProviderResolver->resolveByName($createChargeRequest->paymentProviderName);

        return $paymentProvider->charge($createChargeRequest);
    }
}
