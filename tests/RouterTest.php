<?php

declare(strict_types=1);

namespace Taydence\Tests;

use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use Taydence\Http\Request;
use Taydence\Router;

final class RouterTest extends TestCase
{
    public function testStaticRegexCharactersAreMatchedLiterally(): void
    {
        $router = new Router();
        $router->get('/docs/v1.0', fn () => 'ok');

        $response = $router->dispatch(new Request('GET', '/docs/v1.0'));

        $this->assertSame(200, $response->status());
        $this->assertSame('ok', $response->content());
    }

    public function testRouteParametersAreResolved(): void
    {
        $router = new Router();
        $router->get('/users/{id}', fn (Request $request, string $id) => $id);

        $response = $router->dispatch(new Request('GET', '/users/42'));

        $this->assertSame('42', $response->content());
    }

    public function testDuplicateRoutesForTheSameMethodAreRejected(): void
    {
        $router = new Router();
        $router->get('/users', fn () => 'first');

        $this->expectException(LogicException::class);

        $router->get('/users/', fn () => 'second');
    }

    public function testMalformedRouteParametersAreRejected(): void
    {
        $router = new Router();

        $this->expectException(InvalidArgumentException::class);

        $router->get('/users/{id', fn () => 'invalid');
    }

    public function testDuplicateRouteParameterNamesAreRejected(): void
    {
        $router = new Router();

        $this->expectException(InvalidArgumentException::class);

        $router->get('/users/{id}/orders/{id}', fn () => 'invalid');
    }

    public function testEmptyPathSegmentsAreRejected(): void
    {
        $router = new Router();

        $this->expectException(InvalidArgumentException::class);

        $router->get('/users//orders', fn () => 'invalid');
    }

    public function testDifferentHttpMethodsCanRegisterTheSamePath(): void
    {
        $router = new Router();
        $router->get('/users', fn () => 'read');
        $router->post('/users', fn () => 'create');

        $response = $router->dispatch(new Request('POST', '/users'));

        $this->assertSame('create', $response->content());
    }

    public function testUnregisteredHttpMethodReturnsNotFound(): void
    {
        $router = new Router();
        $router->get('/users', fn () => 'read');

        $response = $router->dispatch(new Request('DELETE', '/users'));

        $this->assertSame(404, $response->status());
    }
}
