<?php

namespace App\Element\Piece;

use App\Element\Meta\Pos;
use App\Element\Meta\Color;
use App\Element\Meta\PieceType;

final class Knight implements Piece
{
    private function __construct(
        private Color $color,
        private Pos   $pos,
        private int   $value = 3,
        private bool  $hasMoved = false,
        private bool  $isAttacked = false,
    )
    {
    }

    public static function new(Color $color, Pos $pos): self
    {
        return new self($color, $pos);
    }

    public function position(): Pos
    {
        return $this->pos;
    }

    public function moveTo(Pos $pos): void
    {
        $this->pos = $pos;
    }

    public function color(): Color
    {
        return $this->color;
    }

    public function value(): int
    {
        return $this->value;
    }

    public function hasAlreadyMoved(): bool
    {
        return $this->hasMoved;
    }

    public function isAttacked(): bool
    {
        return $this->isAttacked;
    }

    public function attack(): void
    {
        $this->isAttacked = true;
    }

    public function firstMove(): void
    {
        $this->hasMoved = true;
    }
}