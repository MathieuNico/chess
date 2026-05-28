<?php

declare(strict_types=1);

enum PieceColor {

    case BLACK;
    case WHITE;

    public function opposite(): PieceColor{
        return match($this){
            self::BLACK => self::WHITE,
            self::WHITE => self::BLACK
        };
    }
}

