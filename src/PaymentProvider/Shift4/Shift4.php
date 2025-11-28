<?php

declare(strict_types=1);

namespace App\PaymentProvider\Shift4;

use App\Exception\ChargeFailedException;
use App\PaymentProvider\PaymentProviderInterface;
use App\PaymentProvider\Shift4\Enum\Shift4CreateChargeStatus;
use App\PaymentProvider\Shift4\HttpClient\CardToken\Shift4CardTokenClientInterface;
use App\PaymentProvider\Shift4\HttpClient\Charge\Shift4CreateChargeClientInterface;
use App\Request\Charge\CreateChargeRequest;
use App\Response\Charge\CreateChargeResponse;
use App\Response\Charge\CreateChargeResponseStatus;
use App\Service\MoneyConverter;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Response;

final readonly class Shift4 implements PaymentProviderInterface
{
    public function __construct(
        private Shift4CardTokenClientInterface $tokenClient,
        private Shift4CreateChargeClientInterface $chargeClient,
        private LoggerInterface $logger,
    ) {
    }

    public function charge(CreateChargeRequest $createChargeRequest): CreateChargeResponse
    {
        try {
            $cardTokenDto = $this->tokenClient->request(
                cardNumber: $createChargeRequest->cardNumber,
                expiryMonth: $createChargeRequest->expiryMonth,
                expiryYear: $createChargeRequest->expiryYear,
                cvv: $createChargeRequest->cvv,
            );

            $chargeResponse = $this->chargeClient->request(
                amount: MoneyConverter::toCents($createChargeRequest->amount),
                currency: $createChargeRequest->currency,
                cardToken: $cardTokenDto->token
            );
        } catch (\Throwable $exception) {
            $this->logger->error($exception->getMessage());

            throw new ChargeFailedException(code: Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        if (Shift4CreateChargeStatus::Successful !== $chargeResponse->status) {
            throw new ChargeFailedException(Response::HTTP_BAD_REQUEST);
        }

        return new CreateChargeResponse(
            transactionId: $chargeResponse->transactionId,
            status: CreateChargeResponseStatus::fromShift4($chargeResponse->status),
            amount: $chargeResponse->amount,
            currency: $chargeResponse->currency,
        );
    }
}
