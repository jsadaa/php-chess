<?php

namespace App\Service;

use App\Element\Meta\PieceType;
use App\Element\Piece\Piece;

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
            $piece->isInstanceOf(PieceType::PAWN) => self::PAWN,
            $piece->isInstanceOf(PieceType::KNIGHT) => self::KNIGHT,
            $piece->isInstanceOf(PieceType::BISHOP) => self::BISHOP,
            $piece->isInstanceOf(PieceType::ROOK) => self::ROOK,
            $piece->isInstanceOf(PieceType::QUEEN) => self::QUEEN,
            $piece->isInstanceOf(PieceType::KING) => self::KING,
        };
    }
}
