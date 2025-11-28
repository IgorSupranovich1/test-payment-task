<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\PaymentProvider\Shift4\Enum\Shift4CreateChargeStatus;
use App\Response\Charge\CreateChargeResponseStatus;
use App\Tests\Mock\Shift4CreateChargeClientMock;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class Shift4CreateChargeApiTest extends WebTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->client = Shift4CreateChargeApiTest::createClient();
    }

    public function testPaymentSuccess(): void
    {
        $request = [
            'amount' => 25.99,
            'currency' => 'USD',
            'card' => [
                'number' => '4007000000027',
                'expMonth' => 12,
                'expYear' => 2028,
                'cvv' => '123',
            ],
        ];

        $this->client->request(
            method: 'POST',
            uri: '/api/shift4/charge',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode($request),
        );

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertJsonStringEqualsJsonString(
            json_encode([
                'transactionId' => 'testSuccess',
                'status' => CreateChargeResponseStatus::Success->value,
                'amount' => 25.99,
                'currency' => 'USD',
            ]),
            $this->client->getResponse()->getContent(),
        );
    }

    public function testPaymentFailed(): void
    {
        $request = [
            'amount' => 25.99,
            'currency' => 'USD',
            'card' => [
                'number' => '4007000000027',
                'expMonth' => 12,
                'expYear' => 2028,
                'cvv' => '123',
            ],
        ];

        /** @var Shift4CreateChargeClientMock $shift4CreateChargeClient */
        $shift4CreateChargeClient = Shift4CreateChargeApiTest::getContainer()->get(Shift4CreateChargeClientMock::class);
        $shift4CreateChargeClient->addResponseStatus(Shift4CreateChargeStatus::Failed);

        $this->client->request(
            method: 'POST',
            uri: '/api/shift4/charge',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode($request),
        );

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        $this->assertJsonStringEqualsJsonString(
            json_encode([
                'status' => CreateChargeResponseStatus::Failed->value,
                'message' => 'The payment was declined by the provider.',
            ]),
            $this->client->getResponse()->getContent(),
        );
    }
}
