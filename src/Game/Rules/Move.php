<?php

namespace App\Game\Rules;

use App\Game\Element\Meta\PieceType;
use App\Game\Element\Meta\Pos;

final readonly class Move
{
    private function __construct(
        private Pos $from,
        private Pos $to,
        private ?PieceType $promote
    )
    {
    }

    public static function new(Pos $from, Pos $to, ?PieceType $promote = null): self
    {
        return new self($from, $to, $promote);
    }

    public function from(): Pos
    {
        return $this->from;
    }

    public function to(): Pos
    {
        return $this->to;
    }

    public function promotion(): ?PieceType
    {
        return $this->promote;
    }

    public function isPromotion(): bool
    {
        return $this->promote !== null;
    }

    public function isSameAs(Move $move): bool
    {
        return $this->from->value === $move->from->value &&
            $this->to->value === $move->to->value;
    }
}