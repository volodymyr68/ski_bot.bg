<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMXPath;
use RuntimeException;

class VitoshaWeatherParser
{
    /**
     * @return list<array{
     *     name: string,
     *     altitude: int,
     *     temperature: string,
     *     wind_speed: string,
     *     wind_direction: string,
     *     humidity: string,
     *     pressure: string,
     *     snow_cover: string
     * }>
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
            throw new RuntimeException('The Vitosha weather page could not be parsed.');
        }

        $xpath = new DOMXPath($document);
        $headings = $xpath->query('//h2');

        if ($headings === false) {
            throw new RuntimeException('Could not find weather station headings.');
        }

        $labelMap = [
            'температура' => 'temperature',
            'скорост на вятъра' => 'wind_speed',
            'посока на вятъра' => 'wind_direction',
            'влажност' => 'humidity',
            'атмосферно налягане' => 'pressure',
            'снежна покривка' => 'snow_cover',
        ];

        $stations = [];

        foreach ($headings as $heading) {
            if (! $heading instanceof DOMElement) {
                continue;
            }

            $title = $this->normalize($heading->textContent);

            if (! preg_match('/^(.+?)\s*-\s*(\d+)\s*м$/u', $title, $matches)) {
                continue;
            }

            $container = $heading->parentNode;

            if (! $container instanceof DOMElement) {
                continue;
            }

            $rows = $xpath->query('./table//tr', $container);
            $values = [];

            if ($rows !== false) {
                foreach ($rows as $row) {
                    $header = $row->getElementsByTagName('th')->item(0);
                    $value = $row->getElementsByTagName('td')->item(0);

                    if ($header === null || $value === null) {
                        continue;
                    }

                    $label = mb_strtolower($this->normalize($header->textContent));

                    if (isset($labelMap[$label])) {
                        $values[$labelMap[$label]] = $this->normalize($value->textContent);
                    }
                }
            }

            foreach ($labelMap as $field) {
                if (! isset($values[$field])) {
                    throw new RuntimeException("Weather data is missing the {$field} value for {$matches[1]}.");
                }
            }

            $stations[] = [
                'name' => $this->normalize($matches[1]),
                'altitude' => (int) $matches[2],
                ...$values,
            ];
        }

        if ($stations === []) {
            throw new RuntimeException('No weather stations were found on the Vitosha page.');
        }

        return $stations;
    }

    private function normalize(string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }
}
