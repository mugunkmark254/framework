<?php

declare(strict_types=1);

namespace Taydence\Database;

use InvalidArgumentException;
use PDO;

final class QueryBuilder
{
    private array $columns = ['*'];
    private array $wheres = [];
    private array $bindings = [];
    private ?int $limitValue = null;
    private ?int $offsetValue = null;
    private array $orders = [];

    public function __construct(
        private readonly PDO $pdo,
        private readonly string $table
    ) {
        if (!$this->isIdentifier($this->table)) {
            throw new InvalidArgumentException('Invalid table name.');
        }
    }

    public function select(string ...$columns): self
    {
        $this->columns = $columns ?: ['*'];
        foreach ($this->columns as $column) {
            if ($column !== '*' && !$this->isIdentifier($column)) {
                throw new InvalidArgumentException('Invalid column name.');
            }
        }
        return $this;
    }

    public function where(string $column, string $operator, mixed $value): self
    {
        if (!$this->isIdentifier($column) || !in_array(strtoupper($operator), ['=', '!=', '<>', '<', '<=', '>', '>=', 'LIKE'], true)) {
            throw new InvalidArgumentException('Invalid WHERE clause.');
        }

        $placeholder = ':w' . count($this->bindings);
        $this->wheres[] = "{$column} {$operator} {$placeholder}";
        $this->bindings[$placeholder] = $value;
        return $this;
    }

    public function orderBy(string $column, string $direction = 'asc'): self
    {
        $direction = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';
        if (!$this->isIdentifier($column)) {
            throw new InvalidArgumentException('Invalid order column.');
        }

        $this->orders[] = "{$column} {$direction}";
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limitValue = max(0, $limit);
        return $this;
    }

    public function offset(int $offset): self
    {
        $this->offsetValue = max(0, $offset);
        return $this;
    }

    public function get(): array
    {
        [$sql, $bindings] = $this->selectSql();
        $statement = $this->pdo->prepare($sql);
        $statement->execute($bindings);
        return $statement->fetchAll();
    }

    public function first(): ?array
    {
        $previousLimit = $this->limitValue;
        $this->limitValue = 1;

        try {
            $rows = $this->get();
            return $rows[0] ?? null;
        } finally {
            $this->limitValue = $previousLimit;
        }
    }

    public function insert(array $data): int
    {
        if ($data === []) {
            throw new InvalidArgumentException('Insert data cannot be empty.');
        }

        $columns = array_keys($data);
        foreach ($columns as $column) {
            if (!$this->isIdentifier($column)) {
                throw new InvalidArgumentException('Invalid column name.');
            }
        }
        $placeholders = array_map(
            static fn (string $column) => ':' . $column,
            $columns
        );

        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $statement = $this->pdo->prepare($sql);
        $statement->execute($data);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(array $data): int
    {
        if ($data === []) {
            throw new InvalidArgumentException('Update data cannot be empty.');
        }

        $sets = [];
        $bindings = $this->bindings;

        foreach ($data as $column => $value) {
            if (!$this->isIdentifier($column)) {
                throw new InvalidArgumentException('Invalid column name.');
            }
            $placeholder = ':set_' . $column;
            $sets[] = "{$column} = {$placeholder}";
            $bindings[$placeholder] = $value;
        }

        $sql = 'UPDATE ' . $this->table . ' SET ' . implode(', ', $sets) . $this->whereSql();
        $statement = $this->pdo->prepare($sql);
        $statement->execute($bindings);

        return $statement->rowCount();
    }

    public function delete(): int
    {
        if ($this->wheres === []) {
            throw new InvalidArgumentException('Delete requires at least one WHERE condition.');
        }

        $sql = 'DELETE FROM ' . $this->table . $this->whereSql();
        $statement = $this->pdo->prepare($sql);
        $statement->execute($this->bindings);
        return $statement->rowCount();
    }

    private function selectSql(): array
    {
        $sql = 'SELECT ' . implode(', ', $this->columns) . ' FROM ' . $this->table;
        $sql .= $this->whereSql();

        if ($this->orders !== []) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orders);
        }

        if ($this->limitValue !== null) {
            $sql .= ' LIMIT ' . $this->limitValue;
        }

        if ($this->offsetValue !== null) {
            if ($this->limitValue === null) {
                throw new InvalidArgumentException('Offset requires a limit.');
            }

            $sql .= ' OFFSET ' . $this->offsetValue;
        }

        return [$sql, $this->bindings];
    }

    private function isIdentifier(string $value): bool
    {
        return preg_match('/^[A-Za-z_][A-Za-z0-9_]*(?:\.[A-Za-z_][A-Za-z0-9_]*)?$/', $value) === 1;
    }

    private function whereSql(): string
    {
        return $this->wheres === []
            ? ''
            : ' WHERE ' . implode(' AND ', $this->wheres);
    }
}
