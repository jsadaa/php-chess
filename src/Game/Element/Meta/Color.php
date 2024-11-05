<?php

namespace App\Game\Element\Meta;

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

    public function match(Color $color): bool
    {
        return $this === $color;
    }

    public function opponent(): Color
    {
        return match ($this) {
            self::WHITE => self::BLACK,
            self::BLACK => self::WHITE,
        };
    }
}
