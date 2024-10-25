<?php

declare(strict_types=1);

namespace App\Game\Element\Piece;

use App\Game\Element\Meta\Color;
use App\Game\Element\Meta\PieceType;
use App\Game\Element\Meta\Pos;

final class Pawn implements Piece
{
    private function __construct(
        private readonly Color $color,
        private Pos $pos,
        private readonly int $value = 1,
        private bool $hasMoved = false,
        private bool $isAttacked = false,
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

    public function promoteTo(PieceType $type): Queen|Knight|Bishop|Rook
    {
        return match ($type) {
            PieceType::QUEEN => Queen::new($this->color, $this->pos),
            PieceType::KNIGHT => Knight::new($this->color, $this->pos),
            PieceType::BISHOP => Bishop::new($this->color, $this->pos),
            PieceType::ROOK => Rook::new($this->color, $this->pos),
            default => throw new \InvalidArgumentException('Invalid piece type for pawn promotion. detected: ' . $type->value)
        };
    }
}