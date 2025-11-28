<?php

declare(strict_types=1);

namespace App\Response\Charge;

use App\PaymentProvider\Shift4\Enum\Shift4CreateChargeStatus;

enum CreateChargeResponseStatus: string
{
    case Success = 'success';
    case Failed = 'failed';

    public static function fromShift4(Shift4CreateChargeStatus $status): self
    {
        return match ($status) {
            Shift4CreateChargeStatus::Successful => self::Success,
            default => self::Failed,
        };
    }
}
