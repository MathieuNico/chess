<?php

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

