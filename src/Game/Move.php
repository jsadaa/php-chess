<?php

namespace App\Game;

use App\Game\Element\Meta\PieceType;
use App\Game\Element\Meta\Pos;

final class Move
{
    private function __construct(
        private readonly Pos $from,
        private readonly Pos $to,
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

    public function setPromotion(?PieceType $promote): void
    {
        $this->promote = $promote;
    }

    public function promotionType(): ?PieceType
    {
        return $this->promote;
    }

    public function isPromotion(): bool
    {
        return $this->promote !== null;
    }

    public function match(Move $move): bool
    {
        return $move->from()->match($this->from) &&
            $move->to()->match($this->to) &&
            $move->isPromotion() === $this->isPromotion();
    }
}