<?php

namespace App\Element\Meta;

use App\Element\Piece\Bishop;
use App\Element\Piece\King;
use App\Element\Piece\Knight;
use App\Element\Piece\Pawn;
use App\Element\Piece\Queen;
use App\Element\Piece\Rook;

enum PieceType: string
{
    case KING = King::class;
    case QUEEN = Queen::class;
    case ROOK = Rook::class;
    case BISHOP = Bishop::class;
    case KNIGHT = Knight::class;
    case PAWN = Pawn::class;
}
