<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiFormat
{
    public static function success(mixed $data, int $status = 200, array $extra = []): JsonResponse
    {
        return response()->json(array_merge([
            'code'      => $status,
            'payload'   => $data,
            'timestamp' => now()->toIso8601String(),
            'sign'      => self::sign(),
        ], $extra), $status, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function error(string $message, int $status, array $invalid = []): JsonResponse
    {
        $body = ['code' => $status, 'payload' => null, 'error' => $message];
        if ($invalid) {
            $body['invalid'] = $invalid;
        }
        $body['timestamp'] = now()->toIso8601String();
        $body['sign'] = self::sign();

        return response()->json($body, $status, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function yesNo(mixed $value): string
    {
        return $value ? 'yes' : 'no';
    }

    private static function sign(): string
    {
        return config('lab.slug') . '/' . config('lab.code');
    }
}
