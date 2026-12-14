<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Throwable;

class AppLogger
{
    public static function drive(string $level, string $message, array $context = []): void
    {
        self::write('drive', $level, $message, $context);
    }

    public static function payment(string $level, string $message, array $context = []): void
    {
        self::write('payment', $level, $message, $context);
    }

    public static function error(string $message, array $context = []): void
    {
        self::write('errors', 'error', $message, $context);
    }

    public static function exception(Throwable $exception, array $context = []): void
    {
        $payload = array_merge([
            'type'    => get_class($exception),
            'message' => $exception->getMessage(),
            'file'    => $exception->getFile(),
            'line'    => $exception->getLine(),
            'url'     => request()?->fullUrl(),
            'method'  => request()?->method(),
            'ip'      => request()?->ip(),
            'user_id' => auth()->id(),
        ], $context);

        self::write('errors', 'error', 'Exception: ' . $exception->getMessage(), $payload);

        Log::channel('errors')->error('Stack trace', [
            'trace' => $exception->getTraceAsString(),
        ]);
    }

    private static function write(string $channel, string $level, string $message, array $context): void
    {
        $context = self::enrich($context);
        Log::channel($channel)->{$level}($message, $context);
    }

    private static function enrich(array $context): array
    {
        return array_filter([
            'time'    => now()->toDateTimeString(),
            'url'     => request()?->fullUrl(),
            'user_id' => auth()->id(),
        ] + $context, fn ($v) => $v !== null && $v !== '');
    }
}
