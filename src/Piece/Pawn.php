<?php

declare(strict_types=1);

final class Pawn extends Piece {

    public function __construct(PieceColor $color, Position $position) {
        parent::__construct($color, $position);
        $this->type = PieceType::PAWN;
    }

    protected function isValidMovementShape(Position $target): bool {
        $currentRow = $this->position->getRow();
        $currentCol = $this->position->getColumn();
        $targetRow = $target->getRow();
        $targetCol = $target->getColumn();

        $rowDiff = $targetRow - $currentRow;
        $colDiff = $targetCol - $currentCol;

        $direction = ($this->color === PieceColor::WHITE) ? -1 : 1;
        $startRow = ($this->color === PieceColor::WHITE) ? 6 : 1;

        // Avancée simple rectiligne
        if ($rowDiff === $direction && $colDiff === 0) {
            return true;
        }

        // Avancée double au départ
        if ($currentRow === $startRow && $rowDiff === 2 * $direction && $colDiff === 0) {
            return true;
        }

        // Capture en diagonale
        if ($rowDiff === $direction && abs($colDiff) === 1) {
            return true;
        }

        return false;
    }

    protected function canCapture(Board $board, Position $target): bool {
        $currentRow = $this->position->getRow();
        $currentCol = $this->position->getColumn();
        $targetRow = $target->getRow();
        $targetCol = $target->getColumn();

        $rowDiff = $targetRow - $currentRow;
        $colDiff = $targetCol - $currentCol;

        $direction = ($this->color === PieceColor::WHITE) ? -1 : 1;

        return $rowDiff === $direction && abs($colDiff) === 1;
    }
}