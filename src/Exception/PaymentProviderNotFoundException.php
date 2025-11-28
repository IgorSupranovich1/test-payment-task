<?php

declare(strict_types=1);

namespace App\Exception;

final class PaymentProviderNotFoundException extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('Payment provider not found');
    }
}
