<?php

declare(strict_types=1);

namespace Taydence;

use InvalidArgumentException;
use LogicException;
use Taydence\Http\Request;
use Taydence\Http\Response;

final class Router
{
    private Container $container;

    /** @var array<string, array<int, array{path: string, regex: string, handler: callable|array}>> */
    private array $routes = [];

    public function __construct(?Container $container = null)
    {
        $this->container = $container ?? new Container();
    }

    public function get(string $path, callable|array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, callable|array $handler): void
    {
        $normalizedPath = $this->normalize($path);

        foreach ($this->routes[$method] ?? [] as $registeredRoute) {
            if ($registeredRoute['path'] === $normalizedPath) {
                throw new LogicException(
                    "A {$method} route for [{$normalizedPath}] is already registered."
                );
            }
        }

        $this->routes[$method][] = [
            'path' => $normalizedPath,
            'regex' => $this->compile($normalizedPath),
            'handler' => $handler,
        ];
    }

    public function routes(): array
    {
        return $this->routes;
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes[$request->method()] ?? [] as $route) {
            if (preg_match($route['regex'], $this->normalize($request->path()), $matches) !== 1) {
                continue;
            }

            $parameters = array_filter(
                $matches,
                static fn ($key) => is_string($key),
                ARRAY_FILTER_USE_KEY
            );

            $result = $this->callHandler($route['handler'], $request, $parameters);

            return $result instanceof Response
                ? $result
                : new Response((string) $result);
        }

        return new Response('404 Not Found', 404);
    }

    private function callHandler(callable|array $handler, Request $request, array $parameters): mixed
    {
        if (is_array($handler)) {
            [$controller, $method] = $handler;
            $controller = is_object($controller)
                ? $controller
                : $this->container->make($controller);

            $handler = [$controller, $method];

            if (!is_callable($handler)) {
                throw new LogicException('The registered controller method is not callable.');
            }
        }

        return $handler($request, ...array_values($parameters));
    }

    private function compile(string $path): string
    {
        $path = $this->normalize($path);
        $trimmedPath = trim($path, '/');

        if ($trimmedPath === '') {
            return '#^/$#';
        }

        $parts = explode('/', $trimmedPath);
        $compiled = [];
        $parameterNames = [];

        foreach ($parts as $part) {
            if ($part === '') {
                throw new InvalidArgumentException('Route paths cannot contain empty segments.');
            }

            if (str_contains($part, '{') || str_contains($part, '}')) {
                if (preg_match('/^\{([A-Za-z_][A-Za-z0-9_]*)\}$/', $part, $match) !== 1) {
                    throw new InvalidArgumentException(
                        "Malformed route parameter segment [{$part}]."
                    );
                }

                $name = $match[1];

                if (isset($parameterNames[$name])) {
                    throw new InvalidArgumentException(
                        "Route parameter [{$name}] is defined more than once."
                    );
                }

                $parameterNames[$name] = true;
                $compiled[] = '(?P<' . $name . '>[^/]+)';
                continue;
            }

            $compiled[] = preg_quote($part, '#');
        }

        return '#^/' . implode('/', $compiled) . '/?$#';
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '//' ? '/' : $path;
    }
}
