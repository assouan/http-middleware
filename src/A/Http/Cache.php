<?php

namespace A\Http;

#[\Attribute(\Attribute::TARGET_CLASS)]
class Cache
{
    protected array $attributes;

    public function __construct(string ...$attributes)
    {
        $this->attributes = $attributes;
    }

    public function handle(callable $next, Request $request) : Response
    {
        return $next($request);
    }
}
