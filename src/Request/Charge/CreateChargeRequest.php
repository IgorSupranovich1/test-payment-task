<?php

declare(strict_types=1);

namespace App\Request\Charge;

use Jrm\RequestBundle\Attribute\Body;
use Jrm\RequestBundle\Attribute\PathAttribute;

final readonly class CreateChargeRequest
{
    public function __construct(
        #[PathAttribute('payment_provider_name')]
        public string $paymentProviderName,
        #[Body]
        public float $amount,
        #[Body]
        public string $currency,
        #[Body('card.number')]
        public string $cardNumber,
        #[Body('card.expMonth')]
        public int $expiryMonth,
        #[Body('card.expYear')]
        public int $expiryYear,
        #[Body('card.cvv')]
        public string $cvv,
    ) {
    }
}
