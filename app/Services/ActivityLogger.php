<?php

namespace App\Services;

use App\Models\ActivityLog;

class ActivityLogger
{
    public static function log($request, $action = null, $entityType = null, $entityId = null, $extraData = [])
    {
        ActivityLog::create([
            'user_id' => null, // change if you have auth
            'action' => $action ?? $request->method() . ' ' . $request->path(),
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'data' => array_merge($extraData, [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'body' => $request->all(),
                'ip' => $request->ip(),
                'client' => self::detectClient($request),
                'user_agent' => $request->header('User-Agent'),
            ]),
            'created_at' => now(),
        ]);
    }

private static function detectClient($request)
{
    $agent = strtolower($request->header('User-Agent') ?? '');
    if (str_contains($agent, 'postman')) return 'postman';
    if (str_contains($agent, 'curl') || str_contains($agent, 'httpie')) return 'terminal';
    return 'browser';
}
}