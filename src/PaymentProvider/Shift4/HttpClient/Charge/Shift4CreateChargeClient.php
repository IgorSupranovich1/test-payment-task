<?php

declare(strict_types=1);

namespace App\PaymentProvider\Shift4\HttpClient\Charge;

use GuzzleHttp\Client;
use Symfony\Component\HttpFoundation\Request;

/**
 * @phpstan-import-type Shift4CreateChargeResponseArray from Shift4CreateChargeResponse
 */
final readonly class Shift4CreateChargeClient implements Shift4CreateChargeClientInterface
{
    private const URI_PART = '/charges';

    public function __construct(
        private string $baseUri,
        private string $shift4AuthToken,
        private Client $client,
    ) {
    }

    public function request(int $amount, string $currency, string $cardToken): Shift4CreateChargeResponse
    {
        $response = $this->client->request(
            method: Request::METHOD_POST,
            uri: $this->baseUri.self::URI_PART,
            options: [
                'auth' => [$this->shift4AuthToken, ''],
                'form_params' => [
                    'amount' => $amount,
                    'currency' => $currency,
                    'card' => $cardToken,
                ],
            ]
        );

        /** @var Shift4CreateChargeResponseArray $decodedResponse */
        $decodedResponse = json_decode($response->getBody()->getContents(), true);

        return Shift4CreateChargeResponse::fromArray($decodedResponse);
    }
}
