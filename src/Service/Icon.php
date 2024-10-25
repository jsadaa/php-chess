<?php

namespace App\Service;

use App\Game\Element\Piece\Bishop;
use App\Game\Element\Piece\King;
use App\Game\Element\Piece\Knight;
use App\Game\Element\Piece\Pawn;
use App\Game\Element\Piece\Piece;
use App\Game\Element\Piece\Queen;
use App\Game\Element\Piece\Rook;

enum Icon: string
{
    case PAWN = '♟';
    case KNIGHT = '♞';
    case BISHOP = '♝';
    case ROOK = '♜';
    case QUEEN = '♛';
    case KING = '♚';
    case EMPTY = ' ';

    public static function fromPiece(Piece|null $piece): self
    {
        return match (true) {
            $piece === null => self::EMPTY,
            $piece instanceof Pawn => self::PAWN,
            $piece instanceof Knight => self::KNIGHT,
            $piece instanceof Bishop => self::BISHOP,
            $piece instanceof Rook => self::ROOK,
            $piece instanceof Queen => self::QUEEN,
            $piece instanceof King => self::KING,
        };
    }
}
