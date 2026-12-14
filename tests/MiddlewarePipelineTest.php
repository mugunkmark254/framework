<?php

declare(strict_types=1);

namespace Taydence\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Taydence\Http\MiddlewareInterface;
use Taydence\Http\MiddlewarePipeline;
use Taydence\Http\Request;
use Taydence\Http\Response;

final class MiddlewarePipelineTest extends TestCase
{
    public function testMiddlewareRunsInRegistrationOrder(): void
    {
        $events = [];
        $pipeline = new MiddlewarePipeline([
            function (Request $request, callable $next) use (&$events): Response {
                $events[] = 'first-before';
                $response = $next($request);
                $events[] = 'first-after';

                return $response;
            },
            function (Request $request, callable $next) use (&$events): Response {
                $events[] = 'second-before';
                $response = $next($request);
                $events[] = 'second-after';

                return $response;
            },
        ]);

        $response = $pipeline->handle(
            new Request('GET', '/'),
            function () use (&$events): Response {
                $events[] = 'destination';

                return new Response('ok');
            }
        );

        $this->assertSame('ok', $response->content());
        $this->assertSame([
            'first-before',
            'second-before',
            'destination',
            'second-after',
            'first-after',
        ], $events);
    }

    public function testMiddlewareCanShortCircuitThePipeline(): void
    {
        $destinationCalled = false;
        $pipeline = new MiddlewarePipeline([
            static fn (Request $request, callable $next): Response =>
                new Response('blocked', 403),
        ]);

        $response = $pipeline->handle(
            new Request('GET', '/private'),
            function () use (&$destinationCalled): Response {
                $destinationCalled = true;

                return new Response('allowed');
            }
        );

        $this->assertSame(403, $response->status());
        $this->assertSame('blocked', $response->content());
        $this->assertFalse($destinationCalled);
    }

    public function testMiddlewareInterfaceImplementationsAreSupported(): void
    {
        $middleware = new class implements MiddlewareInterface {
            public function handle(Request $request, callable $next): Response
            {
                return $next($request)->withHeader('X-Test', 'passed');
            }
        };

        $pipeline = new MiddlewarePipeline([$middleware]);
        $response = $pipeline->handle(
            new Request('GET', '/'),
            static fn (): Response => new Response('ok')
        );

        $this->assertSame('ok', $response->content());
    }

    public function testCallableMiddlewareStringResponsesAreNormalized(): void
    {
        $pipeline = new MiddlewarePipeline([
            static fn (Request $request, callable $next): string => 'plain response',
        ]);

        $response = $pipeline->handle(
            new Request('GET', '/'),
            static fn (): Response => new Response('unused')
        );

        $this->assertSame('plain response', $response->content());
        $this->assertSame(200, $response->status());
    }

    public function testDestinationStringResponsesAreNormalized(): void
    {
        $pipeline = new MiddlewarePipeline();

        $response = $pipeline->handle(
            new Request('GET', '/'),
            static fn (): string => 'destination response'
        );

        $this->assertSame('destination response', $response->content());
    }

    public function testInvalidMiddlewareIsRejectedDuringConstruction(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new MiddlewarePipeline(['not-callable']);
    }
}
