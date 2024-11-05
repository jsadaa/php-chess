<?php

namespace App\Engine\History;

use App\Game\Element\Meta\Pos;
use App\Game\Element\Piece\Piece;

class Record
{
    private Pos $from;
    private Pos $to;
    private Piece $playingPiece;
    private ?Piece $capturedPiece;
    private ?Piece $promotion;

    private function __construct(Pos $from, Pos $to, Piece $playingPiece, ?Piece $capturedPiece, ?Piece $promotion)
    {
        $this->from = $from;
        $this->to = $to;
        $this->playingPiece = $playingPiece;
        $this->capturedPiece = $capturedPiece;
        $this->promotion = $promotion;
    }

    public static function of(Pos $from, Pos $to, Piece $playingPiece, ?Piece $capturedPiece, ?Piece $promotion): Record
    {
        return new self($from, $to, $playingPiece, $capturedPiece, $promotion);
    }

    public function __clone(): void
    {
        $this->playingPiece = clone $this->playingPiece;
        $this->capturedPiece = $this->capturedPiece ? clone $this->capturedPiece : null;
        $this->promotion = $this->promotion ? clone $this->promotion : null;
    }

    public function from(): Pos
    {
        return $this->from;
    }

    public function to(): Pos
    {
        return $this->to;
    }

    public function playingPiece(): Piece
    {
        return $this->playingPiece;
    }

    public function capturedPiece(): ?Piece
    {
        return $this->capturedPiece;
    }

    public function promotion(): ?Piece
    {
        return $this->promotion;
    }
}