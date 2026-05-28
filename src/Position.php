<?php

declare(strict_types=1);

class Position {

    private int $row;
    private int $column; 

    public function __construct(int $row, int $column) {
        if ($row < 0 || $row > 7) {
            throw new Exception("Mauvaise ligne");
        }
        if ($column < 0 || $column > 7) {
            throw new Exception("Mauvaise colonne");
        }
        $this->row = $row;
        $this->column = $column;
    }

    public function getRow(): int {
        return $this->row;
    }

    public function getColumn(): int {
        return $this->column;
    }

    public function equals(Position $other): bool {
        return $this->row === $other->getRow() && $this->column === $other->getColumn();
    }

    public function toKey(): string {
        return $this->getRow() . ":" . $this->getColumn();
    }

    public static function fromKey(string $key): Position {
        $parts = explode(":", $key);
        if (count($parts) !== 2) {
            throw new Exception("Format de clé invalide");
        }
        return new Position((int)$parts[0], (int)$parts[1]);
    }
}