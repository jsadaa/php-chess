<?php

namespace App\Game\Rules;

enum GameStatus
{
    case WHITE_MATES;
    case BLACK_MATES;
    case STALEMATE;
    case CONTINUE;
}
