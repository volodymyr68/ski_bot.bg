<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMXPath;
use RuntimeException;

class BorovetsWeatherParser
{
    /**
     * @return array{
     *     name: string,
     *     altitude: int,
     *     temperature: string,
     *     wind_speed: string,
     *     wind_direction: string,
     *     humidity: string,
     *     pressure: string,
     *     snow_cover: string,
     *     updated_at?: string
     * }
     */
    public function parse(string $html): array
    {
        $document = new DOMDocument;
        $previousErrorSetting = libxml_use_internal_errors(true);

        try {
            $loaded = $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorSetting);
        }

        if (! $loaded) {
            throw new RuntimeException('The Borovets webcam page could not be parsed.');
        }

        $xpath = new DOMXPath($document);
        $stationTitle = $xpath->query(
            '//div[contains(concat(" ", normalize-space(@class), " "), " area__title ")]/strong[contains(normalize-space(.), "Център Боровец")]'
        )?->item(0);

        if (! $stationTitle instanceof DOMElement) {
            throw new RuntimeException('The Borovets weather station was not found on the page.');
        }

        $widget = $stationTitle->parentNode?->parentNode?->parentNode?->parentNode;

        if (! $widget instanceof DOMElement) {
            throw new RuntimeException('The Borovets weather widget could not be read.');
        }

        $altitudeNode = $xpath->query(
            './/div[contains(concat(" ", normalize-space(@class), " "), " area__text ")]',
            $widget,
        )?->item(0);
        $temperature = '';
        $temperatureRows = $xpath->query(
            './/table[contains(@class, "weather-table")]//tr',
            $widget,
        );

        if ($temperatureRows !== false) {
            foreach ($temperatureRows as $row) {
                if (str_contains($row->getAttribute('class'), 'empty')) {
                    continue;
                }

                $temperatureCell = $row->getElementsByTagName('td')->item(0);

                if ($temperatureCell !== null) {
                    $temperature = $this->normalize($temperatureCell->textContent);
                    break;
                }
            }
        }
        $dataRows = $xpath->query(
            './/table[contains(@class, "weather-sub-table")]//tr',
            $widget,
        );

        if ($altitudeNode === null || $temperature === '' || $dataRows === false) {
            throw new RuntimeException('The Borovets weather details are incomplete.');
        }

        preg_match('/\d+/', $this->normalize($altitudeNode->textContent), $altitudeMatch);

        if (! isset($altitudeMatch[0])) {
            throw new RuntimeException('The Borovets station altitude could not be read.');
        }

        $labels = [
            'вятър' => 'wind_speed',
            'снежна покривка' => 'snow_cover',
            'влажност' => 'humidity',
            'атмосферно налягане' => 'pressure',
            'последна актуализация' => 'updated_at',
        ];
        $values = [];

        foreach ($dataRows as $row) {
            $cells = $row->getElementsByTagName('td');

            if ($cells->length < 2) {
                continue;
            }

            $label = mb_strtolower(rtrim($this->normalize($cells->item(0)->textContent), ':'));

            if (isset($labels[$label])) {
                $values[$labels[$label]] = $this->normalize($cells->item(1)->textContent);
            }
        }

        foreach (['wind_speed', 'snow_cover', 'humidity', 'pressure'] as $requiredField) {
            if (! isset($values[$requiredField])) {
                throw new RuntimeException("The Borovets weather value {$requiredField} is missing.");
            }
        }

        return [
            'name' => $this->normalize($stationTitle->textContent),
            'altitude' => (int) $altitudeMatch[0],
            'temperature' => str_contains($temperature, 'C')
                ? $temperature
                : $temperature.' C',
            'wind_speed' => $values['wind_speed'],
            'wind_direction' => '—',
            'humidity' => $values['humidity'],
            'pressure' => $values['pressure'],
            'snow_cover' => $values['snow_cover'],
            ...(isset($values['updated_at']) ? ['updated_at' => $values['updated_at']] : []),
        ];
    }

    private function normalize(string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }
}
