<?php

namespace A\Http;

class Pipeline
{
    protected array $middlewares = [];

    public function __construct(protected mixed $handler)
    {
    }

    public function pipe(callable $middleware) : static
    {
        $this->middlewares[] = $middleware;

        return $this;
    }

    public function handle(Request $request) : Response
    {
        $next = fn (Request $request) => $this->handler->handle($request);

        foreach (array_reverse($this->middlewares) as $middleware)
        {
            $next = fn (Request $request) => $middleware($request, $next);
        }

        return $next($request);
    }
}
