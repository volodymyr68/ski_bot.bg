<?php

namespace App\Console\Commands;

use Amp\ByteStream\ReadableBuffer;
use App\Clients\BorovetsClient;
use App\Clients\VitoshaClient;
use App\Services\BorovetsWeatherParser;
use App\Services\VitoshaWeatherParser;
use App\Services\WeatherMessageService;
use danog\MadelineProto\API;
use danog\MadelineProto\ParseMode;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Throwable;

#[Signature('vitosha:send-weather {--dry-run : Fetch and format the latest data without posting to Telegram}')]
#[Description('Post Vitosha and Borovets weather and webcam photos to the configured Telegram channel')]
class SendVitoshaWeatherCommand extends Command
{
    public function handle(
        VitoshaClient $vitoshaClient,
        VitoshaWeatherParser $weatherParser,
        BorovetsClient $borovetsClient,
        BorovetsWeatherParser $borovetsWeatherParser,
        WeatherMessageService $messageService,
    ): int {
        try {
            $stations = $weatherParser->parse(
                $vitoshaClient->getWeatherPage()->throw()->body(),
            );

            if (count($stations) < 2) {
                throw new \RuntimeException('The Vitosha page did not provide both weather stations.');
            }

            $photos = [
                [
                    'resort' => 'Витоша',
                    'station' => $stations[0],
                    'response' => $vitoshaClient->getFirstLiveCam()->throw(),
                    'file_name' => 'vitosha-camera-1.jpg',
                ],
                [
                    'resort' => 'Витоша',
                    'station' => $stations[1],
                    'response' => $vitoshaClient->getSecondLiveCam()->throw(),
                    'file_name' => 'vitosha-camera-2.jpg',
                ],
            ];

            $borovetsStation = $borovetsWeatherParser->parse(
                $borovetsClient->getWeatherPage()->throw()->body(),
            );

            $photos[] = [
                'resort' => 'Боровец',
                'station' => $borovetsStation,
                'response' => $borovetsClient->getFirstLiveCam()->throw(),
                'file_name' => 'borovets-camera-1.jpg',
            ];
            $photos[] = [
                'resort' => 'Боровец',
                'station' => $borovetsStation,
                'response' => $borovetsClient->getSecondLiveCam()->throw(),
                'file_name' => 'borovets-camera-2.jpg',
            ];

            if ($this->option('dry-run')) {
                foreach ($photos as $photo) {
                    $this->line($messageService->generate([$photo['station']], $photo['resort']));
                    $this->line('JPEG отримано: '.strlen($photo['response']->body()).' байт');
                    $this->newLine();
                }

                return self::SUCCESS;
            }

            $botToken = config('services.ski_bot.api_token');
            $channelId = config('services.ski_bot.channel_id');

            if (! is_string($botToken) || trim($botToken) === '') {
                $this->error('Set TELEGRAM_BOT_KEY in the .env file.');

                return self::FAILURE;
            }

            if (! is_string($channelId) || trim($channelId) === '') {
                $this->error('Set TELEGRAM_CHANNEL_ID in the .env file.');

                return self::FAILURE;
            }

            $channelId = trim($channelId);

            if (is_numeric($channelId) && ! str_starts_with($channelId, '-100')) {
                $this->error('A numeric channel ID must start with -100. Otherwise, use the channel username like @my_channel.');

                return self::FAILURE;
            }

            $sessionDirectory = storage_path('app/private/madeline');
            File::ensureDirectoryExists($sessionDirectory);

            $telegram = new API($sessionDirectory.'/bot.madeline');
            $telegram->botLogin($botToken);

            $channelPeer = filter_var($channelId, FILTER_VALIDATE_INT);
            $channelPeer = $channelPeer === false ? $channelId : $channelPeer;

            if (is_int($channelPeer)) {
                $knownPeers = $telegram->getDialogIds();

                if (! in_array($channelPeer, $knownPeers)) {
                    $this->error('The bot cannot see this channel. Add it as an administrator, then retry.');

                    return self::FAILURE;
                }
            }

            $telegram->getInfo($channelPeer);

            foreach ($photos as $photo) {
                $telegram->sendPhoto(
                    peer: $channelPeer,
                    file: new ReadableBuffer($photo['response']->body()),
                    caption: $messageService->generate([$photo['station']], $photo['resort']),
                    parseMode: ParseMode::HTML,
                    fileName: $photo['file_name'],
                );
            }

            $this->info('Опубліковано фото з погодою Вітоші та Боровця в Telegram-каналі.');

            return self::SUCCESS;
        } catch (Throwable $exception) {
            report($exception);
            $this->error('Не вдалося опублікувати погоду. Перевір налаштування та storage/logs/laravel.log.');

            return self::FAILURE;
        }
    }
}
