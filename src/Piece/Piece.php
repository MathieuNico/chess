<?php

declare(strict_types=1);

abstract class Piece implements Renderable {
    protected PieceColor $color;
    protected Position $position;
    protected PieceType $type;

    public function __construct(PieceColor $color, Position $position) {
        $this->color = $color;
        $this->position = $position;
    }

    public function getColor(): PieceColor {
        return $this->color;
    }

    public function getPosition(): Position {
        return $this->position;
    }

    public function setPosition(Position $position): void {
        $this->position = $position;
    }

    public function getType(): PieceType {
        return $this->type;
    }

    public function render(): string {
        $char = match ($this->type) {
            PieceType::KING => 'K',
            PieceType::QUEEN => 'Q',
            PieceType::ROOK => 'R',
            PieceType::BISHOP => 'B',
            PieceType::KNIGHT => 'N',
            PieceType::PAWN => 'P',
        };
        return $this->color === PieceColor::WHITE ? $char : strtolower($char);
    }

    public function canMove(Board $board, Position $target): bool {
        // 1. la pièce ne reste pas sur place
        if ($this->position->equals($target)) {
            return false;
        }

        // 2. la forme du déplacement est valide
        if (!$this->isValidMovementShape($target)) {
            return false;
        }

        // 3. la case cible n'est pas occupée par un allié
        $targetPiece = $board->getPieceAt($target);
        if ($targetPiece !== null && $targetPiece->getColor() === $this->color) {
            return false;
        }

        // 4. si la pièce n'est pas un cavalier, le chemin est libre
        if ($this->type !== PieceType::KNIGHT) {
            if (!$board->isPathClear($this->position, $target)) {
                return false;
            }
        }

        // Règle spécifique pour le pion : capture diagonale vs avance rectiligne
        if ($this->type === PieceType::PAWN) {
            $colDiff = abs($target->getColumn() - $this->position->getColumn());
            if ($colDiff !== 0) {
                // Diagonale : il doit y avoir une pièce ennemie sur la case cible
                if ($targetPiece === null || !$this->canCapture($board, $target)) {
                    return false;
                }
            } else {
                // Rectiligne : la case cible doit être vide
                if ($targetPiece !== null) {
                    return false;
                }
            }
        }

        return true;
    }

    abstract protected function isValidMovementShape(Position $target): bool;

    protected function canCapture(Board $board, Position $target): bool {
        return $this->isValidMovementShape($target);
    }
}