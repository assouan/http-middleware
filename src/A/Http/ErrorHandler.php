<?php

namespace A\Http;

use A\Http\Exception\HttpException;

class ErrorHandler
{
    public function handle(callable $next, Request $request) : Response
    {
        try
        {
            return $next($request);
        }
        catch (HttpException $exception)
        {
            return new Response(
                status: $exception->getStatusCode(),
                reason: $exception->getReasonPhrase(),
                body: $exception->getReasonPhrase(),
            );
        }
    }
}
