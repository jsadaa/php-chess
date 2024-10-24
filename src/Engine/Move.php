<?php

namespace App\Engine;

use App\Element\Meta\Pos;

final readonly class Move
{
    private function __construct(
        private Pos $from,
        private Pos $to,
    )
    {
    }

    public static function new(Pos $from, Pos $to): self
    {
        return new self($from, $to);
    }

    public function from(): Pos
    {
        return $this->from;
    }

    public function to(): Pos
    {
        return $this->to;
    }
}