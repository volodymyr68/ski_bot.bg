<?php

namespace App\Clients;

use App\Enums\RequestMethods;
use Illuminate\Http\Client\Response;

class BorovetsClient extends Client
{
    public function getWeatherPage(): Response
    {
        return $this->makeRequest(
            'https://www.borovets-bg.com/bg/info/ueb-kameri',
            RequestMethods::GET,
            $this->getHeaders(),
            timeout: 60,
        );
    }

    public function getFirstLiveCam(): Response
    {
        return $this->makeRequest(
            'https://media.borovets-bg.com/cams/channel?channel=171&ts=1544081504407',
            RequestMethods::GET,
            $this->getHeaders(),
        );
    }

    public function getSecondLiveCam(): Response
    {
        return $this->makeRequest(
            'https://media.borovets-bg.com/cams/channel?channel=161&ts=1796043682663',
            RequestMethods::GET,
            $this->getHeaders(),
        );
    }

    /** @return array<string, string> */
    private function getHeaders(): array
    {
        return [
            'User-Agent' => 'Mozilla/5.0',
            'Referer' => 'https://www.borovets-bg.com/bg/info/ueb-kameri',
        ];
    }
}
