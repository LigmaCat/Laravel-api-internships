<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\ActivityLogger;

class LogRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        ActivityLogger::log(
            $request,
            null, // null = default to method + path
            null,
            null,
            ['status_code' => $response->getStatusCode()]
        );

        return $response;
    }
}