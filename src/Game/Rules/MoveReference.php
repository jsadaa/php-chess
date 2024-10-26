<?php

namespace App\Game\Rules;

enum MoveReference
{
    public const array ROOK = [
        -10, 10, -1, 1
    ];
    public const array KNIGHT = [
        -12, -21, -19, -8, 12, 21, 19, 8
    ];
    public const array BISHOP = [
        -11, -9, 9, 11
    ];
}