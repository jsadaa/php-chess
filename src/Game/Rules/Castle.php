<?php

namespace App\Game\Rules;

enum Castle
{
    case KING_SIDE;
    case QUEEN_SIDE;

    public function match(Castle $side): bool
    {
        return $this === $side;
    }
}
