<?php

declare(strict_types=1);

namespace Taydence\Http;

use InvalidArgumentException;

final class MiddlewarePipeline
{
    /** @param list<MiddlewareInterface|callable> $middleware */
    public function __construct(
        private readonly array $middleware = []
    ) {
        foreach ($this->middleware as $index => $item) {
            if (!$item instanceof MiddlewareInterface && !is_callable($item)) {
                throw new InvalidArgumentException(
                    "Middleware at index {$index} must implement MiddlewareInterface or be callable."
                );
            }
        }
    }

    public function handle(Request $request, callable $destination): Response
    {
        $next = static function (Request $request) use ($destination): Response {
            $response = $destination($request);

            return $response instanceof Response
                ? $response
                : new Response((string) $response);
        };

        foreach (array_reverse($this->middleware) as $middleware) {
            $next = static function (Request $request) use ($middleware, $next): Response {
                if ($middleware instanceof MiddlewareInterface) {
                    return $middleware->handle($request, $next);
                }

                $response = $middleware($request, $next);

                return $response instanceof Response
                    ? $response
                    : new Response((string) $response);
            };
        }

        return $next($request);
    }
}
