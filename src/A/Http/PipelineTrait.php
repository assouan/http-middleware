<?php

namespace A\Http;

trait PipelineTrait
{
    protected array $middlewares = [];

    public function pipe(callable $middleware) : static
    {
        $this->middlewares[] = $middleware;

        return $this;
    }
}
