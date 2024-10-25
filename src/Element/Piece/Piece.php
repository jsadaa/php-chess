<?php

declare(strict_types=1);

namespace App\Element\Piece;

use App\Element\Meta\Pos;
use App\Element\Meta\Color;
use App\Element\Meta\PieceType;

interface Piece
{
    public static function new(Color $color, Pos $pos): self;
    public function position(): Pos;
    public function moveTo(Pos $pos): void;
    public function color(): Color;
    public function value(): int;
    public function hasAlreadyMoved(): bool;
    public function firstMove(): void;
    public function isAttacked(): bool;
    public function attack(): void;
}