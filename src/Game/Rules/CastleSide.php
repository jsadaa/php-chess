<?php

namespace App\Game\Rules;

enum CastleSide
{
    case KING_SIDE;
    case QUEEN_SIDE;

    public function is(CastleSide $side): bool
    {
        return $this === $side;
    }
}
