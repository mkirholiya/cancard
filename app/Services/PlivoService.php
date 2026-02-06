<?php

namespace App\Services;

use Plivo\RestClient;
use Plivo\Exceptions\PlivoRestException;
use Exception;

class PlivoService
{
    protected $client;

    public function __construct()
    {
        $this->client = new RestClient(
            config('plivo.auth_id'),
            config('plivo.auth_token')
        );
    }

    /**
     * Send SMS
     *
     * @param string $to
     * @param string $message
     * @return bool
     * @throws Exception
     */
    public function message($to, $message)
    {
        $source = config('plivo.phone_number');

        $to = '+' . ltrim(preg_replace('/\D/', '', $to), '0');

        try {
            $response = $this->client->messages->create(
                $source,
                [$to],
                $message
            );

            // If Plivo returns error object
            if (isset($response->error) && $response->error) {
                throw new Exception(
                    $response->error,
                    isset($response->statusCode) ? $response->statusCode : 400
                );
            }

            return true;

        } catch (PlivoRestException $e) {
            throw new Exception($e->getMessage(), $e->getCode());
        }
    }
}
