<?php

declare(strict_types=1);

namespace App\PaymentProvider\Shift4\Enum;

enum Shift4CreateChargeStatus: string
{
    case Failed = 'failed';
    case Pending = 'pending';
    case Successful = 'successful';
}
