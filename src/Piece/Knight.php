<?php

declare(strict_types=1);

final class Knight extends Piece {

    public function __construct(PieceColor $color, Position $position) {
        parent::__construct($color, $position);
        $this->type = PieceType::KNIGHT;
    }

    protected function isValidMovementShape(Position $target): bool {
        $current = $this->position;

        $rowDiff = abs($target->getRow() - $current->getRow());
        $colDiff = abs($target->getColumn() - $current->getColumn());

        return ($rowDiff === 2 && $colDiff === 1) || ($rowDiff === 1 && $colDiff === 2);
    }
}
