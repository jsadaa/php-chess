<?php

namespace App\Tool;

use App\Game\Piece\Bishop;
use App\Game\Piece\King;
use App\Game\Piece\Knight;
use App\Game\Piece\Pawn;
use App\Game\Piece\Piece;
use App\Game\Piece\Queen;
use App\Game\Piece\Rook;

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
