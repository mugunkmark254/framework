<?php

declare(strict_types=1);

namespace Taydence\Tests;

use InvalidArgumentException;
use PDO;
use PHPUnit\Framework\TestCase;
use Taydence\Database\QueryBuilder;

final class QueryBuilderTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, email TEXT)');
    }

    public function testCrudOperationsWork(): void
    {
        $query = new QueryBuilder($this->pdo, 'users');

        $id = $query->insert([
            'name' => 'Mark',
            'email' => 'mark@example.com',
        ]);

        $row = $query->where('id', '=', $id)->first();

        $this->assertSame('Mark', $row['name']);

        $updated = $query->where('id', '=', $id)->update(['name' => 'Mugun']);
        $this->assertSame(1, $updated);

        $this->assertSame('Mugun', $query->where('id', '=', $id)->first()['name']);

        $deleted = $query->where('id', '=', $id)->delete();
        $this->assertSame(1, $deleted);
        $this->assertNull($query->where('id', '=', $id)->first());
    }

    public function testEmptyInsertAndUpdateAreRejected(): void
    {
        $query = new QueryBuilder($this->pdo, 'users');

        try {
            $query->insert([]);
            $this->fail('Empty inserts must be rejected.');
        } catch (InvalidArgumentException $exception) {
            $this->assertSame('Insert data cannot be empty.', $exception->getMessage());
        }

        try {
            $query->update([]);
            $this->fail('Empty updates must be rejected.');
        } catch (InvalidArgumentException $exception) {
            $this->assertSame('Update data cannot be empty.', $exception->getMessage());
        }
    }

    public function testFirstDoesNotChangeTheBuildersExistingLimit(): void
    {
        $query = new QueryBuilder($this->pdo, 'users');
        $query->insert(['name' => 'First', 'email' => 'first@example.com']);
        $query->insert(['name' => 'Second', 'email' => 'second@example.com']);

        $this->assertSame('First', $query->first()['name']);
        $this->assertCount(2, $query->get());
    }

    public function testOffsetRequiresALimit(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Offset requires a limit.');

        (new QueryBuilder($this->pdo, 'users'))->offset(10)->get();
    }

    public function testDeleteRequiresAWhereCondition(): void
    {
        $query = new QueryBuilder($this->pdo, 'users');
        $query->insert(['name' => 'Keep me', 'email' => 'keep@example.com']);

        try {
            $query->delete();
            $this->fail('A delete without WHERE must be rejected.');
        } catch (InvalidArgumentException $exception) {
            $this->assertSame('Delete requires at least one WHERE condition.', $exception->getMessage());
        }

        $this->assertCount(1, $query->get());
    }

}
