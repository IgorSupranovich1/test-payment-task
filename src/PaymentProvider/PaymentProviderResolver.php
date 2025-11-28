<?php

declare(strict_types=1);

namespace App\PaymentProvider;

use App\Exception\PaymentProviderNotFoundException;

final class PaymentProviderResolver
{
    /**
     * @param array<PaymentProviderInterface> $providers
     */
    public function __construct(
        private array $providers = [],
    ) {
    }

    public function addProvider(string $providerName, PaymentProviderInterface $paymentProvider): void
    {
        $this->providers[$providerName] = $paymentProvider;
    }

    public function resolveByName(string $providerName): PaymentProviderInterface
    {
        return $this->providers[$providerName] ?? throw new PaymentProviderNotFoundException();
    }
}
