<?php

namespace App\Game\Meta;

use App\Game\Piece\Bishop;
use App\Game\Piece\King;
use App\Game\Piece\Knight;
use App\Game\Piece\Pawn;
use App\Game\Piece\Queen;
use App\Game\Piece\Rook;

enum PieceType: string
{
    case KING = King::class;
    case QUEEN = Queen::class;
    case ROOK = Rook::class;
    case BISHOP = Bishop::class;
    case KNIGHT = Knight::class;
    case PAWN = Pawn::class;

    public static function fromString(string $pieceType): PieceType
    {
        return match ($pieceType) {
            'K', 'k' => self::KING,
            'Q', 'q' => self::QUEEN,
            'R', 'r' => self::ROOK,
            'B', 'b' => self::BISHOP,
            'N', 'n' => self::KNIGHT,
            'P', 'p' => self::PAWN,
            default => throw new \InvalidArgumentException('Invalid piece type. detected: ' . $pieceType),
        };
    }
}
