<?php

namespace App\Game\Rules;

enum Castle
{
    case KING_SIDE;
    case QUEEN_SIDE;

    public function is(Castle $side): bool
    {
        return $this === $side;
    }
}
