<?php

declare(strict_types=1);

class Board implements Renderable {
    private array $pieces = [];

    public function placePiece(Piece $piece): void {
        $key = $piece->getPosition()->toKey();
        $this->pieces[$key] = $piece;
    }
    
    public function getPieceAt(Position $position): ?Piece {
        $key = $position->toKey();
        return $this->pieces[$key] ?? null;
    }

    public function hasPieceAt(Position $position): bool {
        $key = $position->toKey();
        return isset($this->pieces[$key]);
    }

    public function removePieceAt(Position $position): void {
        $key = $position->toKey();
        if (isset($this->pieces[$key])) {
            unset($this->pieces[$key]);
        }
    }

    public function movePiece(Position $from, Position $to): void {
        $piece = $this->getPieceAt($from);
        if ($piece !== null) {
            $this->removePieceAt($from);
            // Si la case cible contient une pièce, on la capture (retire du plateau)
            if ($this->hasPieceAt($to)) {
                $this->removePieceAt($to);
            }
            $piece->setPosition($to);
            $this->placePiece($piece);
        }
    }

    public function isPathClear(Position $from, Position $to): bool {
        $rowStep = $to->getRow() <=> $from->getRow();
        $colStep = $to->getColumn() <=> $from->getColumn();

        $row = $from->getRow() + $rowStep;
        $col = $from->getColumn() + $colStep;

        while ($row !== $to->getRow() || $col !== $to->getColumn()) {
            $currentPos = new Position($row, $col);
            if ($this->hasPieceAt($currentPos)) {
                return false;
            }
            $row += $rowStep;
            $col += $colStep; 
        }
        return true;
    }

    public function getPieces(): array {
        return array_values($this->pieces);
    }

    public function getKingPosition(PieceColor $color): ?Position {
        foreach ($this->pieces as $piece) {
            if ($piece->getType() === PieceType::KING && $piece->getColor() === $color) {
                return $piece->getPosition();
            }
        }
        return null;
    }

    public function render(): string {
        $output = "";
        for ($row = 0; $row < 8; $row++) {
            $output .= $row . " ";
            for ($col = 0; $col < 8; $col++) {
                $pos = new Position($row, $col);
                $piece = $this->getPieceAt($pos);
                if ($piece !== null) {
                    $output .= $piece->render() . " ";
                } else {
                    $output .= ". ";
                }
            }
            $output .= "\n";
        }
        $output .= "  0 1 2 3 4 5 6 7\n";
        return $output;
    }
}