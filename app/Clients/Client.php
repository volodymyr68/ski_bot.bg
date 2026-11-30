<?php

namespace App\Clients;

use App\Enums\RequestMethods;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class Client
{
    public function makeRequest(
        string $url,
        RequestMethods $method,
        array $headers = [],
        array $body = [],
        int $timeout = 15,
    ): Response {
        $options = $body === [] ? [] : ['json' => $body];

        return Http::withHeaders($headers)
            ->connectTimeout(5)
            ->timeout($timeout)
            ->send($method->value, $url, $options);
    }
}
