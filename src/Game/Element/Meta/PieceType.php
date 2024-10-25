<?php

namespace App\Game\Element\Meta;

use App\Game\Element\Piece\Bishop;
use App\Game\Element\Piece\King;
use App\Game\Element\Piece\Knight;
use App\Game\Element\Piece\Pawn;
use App\Game\Element\Piece\Queen;
use App\Game\Element\Piece\Rook;

enum PieceType: string
{
    case KING = King::class;
    case QUEEN = Queen::class;
    case ROOK = Rook::class;
    case BISHOP = Bishop::class;
    case KNIGHT = Knight::class;
    case PAWN = Pawn::class;
}
