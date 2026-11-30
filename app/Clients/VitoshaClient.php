<?php

namespace App\Clients;

use App\Enums\RequestMethods;
use Illuminate\Http\Client\Response;

class VitoshaClient extends Client
{
    public function getWeatherPage(): Response
    {
        return $this->makeRequest(
            'https://www.skivitosha.com/summer/information/weather',
            RequestMethods::GET,
            $this->getVitoshaHeaders(),
        );
    }

    public function getFirstLiveCam(): Response
    {
        return $this->makeRequest(
            'https://www.skivitosha.com/livecam/1',
            RequestMethods::GET,
            $this->getVitoshaHeaders(),
        );
    }

    public function getSecondLiveCam(): Response
    {
        return $this->makeRequest(
            'https://www.skivitosha.com/livecam/2',
            RequestMethods::GET,
            $this->getVitoshaHeaders(),
        );
    }

    /** @return array<string, string> */
    private function getVitoshaHeaders(): array
    {
        return [
            'User-Agent' => 'Mozilla/5.0',
            'Referer' => 'https://www.skivitosha.com/summer/information/weather',
        ];
    }
}
