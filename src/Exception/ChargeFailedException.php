<?php

declare(strict_types=1);

namespace App\Exception;

final class ChargeFailedException extends \RuntimeException
{
    public function __construct(int $code)
    {
        parent::__construct('The payment was declined by the provider.', $code);
    }
}
