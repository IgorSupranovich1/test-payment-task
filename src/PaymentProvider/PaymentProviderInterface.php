<?php

declare(strict_types=1);

namespace App\PaymentProvider;

use App\Request\Charge\CreateChargeRequest;
use App\Response\Charge\CreateChargeResponse;

interface PaymentProviderInterface
{
    public function charge(CreateChargeRequest $createChargeRequest): CreateChargeResponse;
}
