<?php

declare(strict_types=1);

namespace App\Listener;

use App\Exception\ChargeFailedException;
use App\Response\Charge\CreateChargeResponseStatus;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;

final class ExceptionListener
{
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if ($exception instanceof ChargeFailedException) {
            $response = new JsonResponse([
                'status' => CreateChargeResponseStatus::Failed->value,
                'message' => $exception->getMessage(),
            ], $exception->getCode());

            $event->setResponse($response);
        }
    }
}
