<?php

namespace App\Element\Meta;

enum Color
{
    case WHITE;
    case BLACK;

    public function toString(): string
    {
        return match ($this) {
            self::WHITE => 'w',
            self::BLACK => 'b',
        };
    }

    public function is(Color $color): bool
    {
        return $this === $color;
    }
}
