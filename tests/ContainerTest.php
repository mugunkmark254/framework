<?php

declare(strict_types=1);

namespace Taydence\Tests;

use PHPUnit\Framework\TestCase;
use Taydence\Container;

final class ContainerTest extends TestCase
{
    public function testSingletonIsShared(): void
    {
        $container = new Container();

        $container->singleton(\stdClass::class, fn () => new \stdClass());

        $this->assertSame(
            $container->make(\stdClass::class),
            $container->make(\stdClass::class)
        );
    }

    public function testBindingCreatesANewInstanceForEachResolution(): void
    {
        $container = new Container();
        $container->bind(\stdClass::class, fn () => new \stdClass());

        $this->assertNotSame(
            $container->make(\stdClass::class),
            $container->make(\stdClass::class)
        );
    }

    public function testRegisteredInstanceIsReturnedDirectly(): void
    {
        $container = new Container();
        $instance = new \stdClass();
        $container->instance(\stdClass::class, $instance);

        $this->assertSame($instance, $container->make(\stdClass::class));
    }

    public function testConstructorDependenciesAreResolvedAutomatically(): void
    {
        $container = new Container();
        $resolved = $container->make(ContainerFixtureConsumer::class);

        $this->assertInstanceOf(ContainerFixtureConsumer::class, $resolved);
        $this->assertInstanceOf(ContainerFixtureDependency::class, $resolved->dependency);
    }

    public function testConstructorDefaultValuesAreUsed(): void
    {
        $resolved = (new Container())->make(ContainerFixtureWithDefault::class);

        $this->assertSame('default-label', $resolved->label);
    }

    public function testUnresolvableScalarParameterHasClearError(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unable to resolve parameter [token].');

        (new Container())->make(ContainerFixtureWithRequiredScalar::class);
    }

    public function testUnknownClassHasClearError(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Cannot resolve [Taydence\\Tests\\MissingContainerFixture].');

        (new Container())->make(MissingContainerFixture::class);
    }

    public function testInterfacesCannotBeInstantiatedDirectly(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Class [Taydence\\Tests\\ContainerFixtureContract] is not instantiable.');

        (new Container())->make(ContainerFixtureContract::class);
    }
}

interface ContainerFixtureContract {}

final class ContainerFixtureDependency {}

final class ContainerFixtureConsumer
{
    public function __construct(public readonly ContainerFixtureDependency $dependency) {}
}

final class ContainerFixtureWithDefault
{
    public function __construct(public readonly string $label = 'default-label') {}
}

final class ContainerFixtureWithRequiredScalar
{
    public function __construct(string $token) {}
}
