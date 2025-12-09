<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class N8nService
{
    public function __construct(
        private readonly Client $client,
    ) {}


    /**
     * Send payload to N8N webhook
     *
     * @throws GuzzleException
     */
    public function send(
        array $payload,
        string $token,
    ) {
        return $this->client->post(
            env('N8N_WEBHOOK_PATH'),
            [
                'json' => $payload,
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]
        );
    }
}
