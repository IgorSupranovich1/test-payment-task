<?php

declare(strict_types=1);

namespace App\Action;

use App\Handler\CreateChargeHandler;
use App\Request\Charge\CreateChargeRequest;
use Jrm\RequestBundle\MapRequest;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class CreateChargeAction
{
    public function __construct(
        private CreateChargeHandler $createChargeHandler,
    ) {
    }

    public function __invoke(#[MapRequest] CreateChargeRequest $request): JsonResponse
    {
        $response = $this->createChargeHandler->handle($request);

        return new JsonResponse([
            'transactionId' => $response->transactionId,
            'status' => $response->status->value,
            'amount' => $response->amount,
            'currency' => $response->currency,
        ]);
    }
}
