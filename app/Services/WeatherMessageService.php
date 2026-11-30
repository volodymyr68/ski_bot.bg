<?php

namespace App\Services;

class WeatherMessageService
{
    /**
     * @param list<array{
     *     name: string,
     *     altitude: int|string,
     *     temperature: int|float|string,
     *     wind_speed: int|float|string,
     *     wind_direction: string,
     *     humidity: int|float|string,
     *     pressure: int|float|string,
     *     snow_cover: string
     * }> $stations
     */
    public function generate(array $stations, string $resortName = 'Витоша'): string
    {
        $lines = ['<b>Погода: '.$this->escape($resortName).'</b>'];

        foreach ($stations as $station) {
            $lines[] = '';
            $lines[] = sprintf(
                '<b>%s — %s м</b>',
                $this->escape($station['name']),
                $this->escape((string) $station['altitude']),
            );
            $lines[] = '🌡 Температура: '.$this->escape((string) $station['temperature']);
            $lines[] = '💨 Вітер: '.$this->escape((string) $station['wind_speed']);
            $lines[] = '🧭 Напрямок вітру: '.$this->escape($station['wind_direction']);
            $lines[] = '💧 Вологість: '.$this->escape((string) $station['humidity']);
            $lines[] = '🔽 Тиск: '.$this->escape((string) $station['pressure']);
            $lines[] = '❄️ Сніг: '.$this->escape($station['snow_cover']);

            if (isset($station['updated_at'])) {
                $lines[] = '🕒 Оновлено: '.$this->escape($station['updated_at']);
            }
        }

        return implode("\n", $lines);
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
