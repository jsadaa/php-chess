<?php

declare(strict_types=1);

namespace App\Game\Piece;

use App\Game\Meta\Color;
use App\Game\Meta\Pos;

interface Piece
{
    public static function new(Color $color, Pos $pos): self;
    public function position(): Pos;
    public function moveTo(Pos $pos): void;
    public function color(): Color;
    public function value(): int;
    public function hasAlreadyMoved(): bool;
    public function firstMove(): Piece;
}