<?php

declare(strict_types=1);

namespace App\Element;

use App\Element\Meta\Pos;
use App\Element\Meta\Color;
use App\Element\Piece\Bishop;
use App\Element\Piece\King;
use App\Element\Piece\Knight;
use App\Element\Piece\Pawn;
use App\Element\Piece\Piece;
use App\Element\Piece\Queen;
use App\Element\Piece\Rook;

final class Board
{
    /** @var Piece|null[] $squareCases  */
    private array $squareCases = [];

    /** @var int[] $EDGES  */
    private const array EDGES = [
        7, 15, 23, 31, 39, 47, 55, 63,
    ];
    private const array MAILBOX64 = [
        21, 22, 23, 24, 25, 26, 27, 28,
        31, 32, 33, 34, 35, 36, 37, 38,
        41, 42, 43, 44, 45, 46, 47, 48,
        51, 52, 53, 54, 55, 56, 57, 58,
        61, 62, 63, 64, 65, 66, 67, 68,
        71, 72, 73, 74, 75, 76, 77, 78,
        81, 82, 83, 84, 85, 86, 87, 88,
        91, 92, 93, 94, 95, 96, 97, 98,
    ];
    private const array MAILBOX120 = [
        -1, -1, -1, -1, -1, -1, -1, -1, -1, -1,
        -1, -1, -1, -1, -1, -1, -1, -1, -1, -1,
        -1, 0, 1, 2, 3, 4, 5, 6, 7, -1,
        -1, 8, 9, 10, 11, 12, 13, 14, 15, -1,
        -1, 16, 17, 18, 19, 20, 21, 22, 23, -1,
        -1, 24, 25, 26, 27, 28, 29, 30, 31, -1,
        -1, 32, 33, 34, 35, 36, 37, 38, 39, -1,
        -1, 40, 41, 42, 43, 44, 45, 46, 47, -1,
        -1, 48, 49, 50, 51, 52, 53, 54, 55, -1,
        -1, 56, 57, 58, 59, 60, 61, 62, 63, -1,
        -1, -1, -1, -1, -1, -1, -1, -1, -1, -1,
        -1, -1, -1, -1, -1, -1, -1, -1, -1, -1,
    ];
    private const array ROOK_MOVES = [
        -10, 10, -1, 1
    ];
    private const array KNIGHT_MOVES = [
        -21, -19, -12, -8, 8, 12, 19, 21
    ];
    private const array BISHOP_MOVES = [
        -11, -9, 9, 11
    ];

    public function __construct()
    {
    }

    public function init(): void
    {
        $this->squareCases = [
            Rook::new(Color::BLACK, Pos::A8),
            Knight::new(Color::BLACK, Pos::B8),
            Bishop::new(Color::BLACK, Pos::C8),
            Queen::new(Color::BLACK, Pos::D8),
            King::new(Color::BLACK, Pos::E8),
            Bishop::new(Color::BLACK, Pos::F8),
            Knight::new(Color::BLACK, Pos::G8),
            Rook::new(Color::BLACK, Pos::H8),
            Pawn::new(Color::BLACK, Pos::A7),
            Pawn::new(Color::BLACK, Pos::B7),
            Pawn::new(Color::BLACK, Pos::C7),
            Pawn::new(Color::BLACK, Pos::D7),
            Pawn::new(Color::BLACK, Pos::E7),
            Pawn::new(Color::BLACK, Pos::F7),
            Pawn::new(Color::BLACK, Pos::G7),
            Pawn::new(Color::BLACK, Pos::H7),
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            Pawn::new(Color::WHITE, Pos::A2),
            Pawn::new(Color::WHITE, Pos::B2),
            Pawn::new(Color::WHITE, Pos::C2),
            Pawn::new(Color::WHITE, Pos::D2),
            Pawn::new(Color::WHITE, Pos::E2),
            Pawn::new(Color::WHITE, Pos::F2),
            Pawn::new(Color::WHITE, Pos::G2),
            Pawn::new(Color::WHITE, Pos::H2),
            Rook::new(Color::WHITE, Pos::A1),
            Knight::new(Color::WHITE, Pos::B1),
            Bishop::new(Color::WHITE, Pos::C1),
            Queen::new(Color::WHITE, Pos::D1),
            King::new(Color::WHITE, Pos::E1),
            Bishop::new(Color::WHITE, Pos::F1),
            Knight::new(Color::WHITE, Pos::G1),
            Rook::new(Color::WHITE, Pos::H1),
        ];
    }

    /** @return Piece|null[] */
    public function squareCases(): array
    {
        return $this->squareCases;
    }

    /** @return int[] */
    public function edges(): array
    {
        return self::EDGES;
    }

    public function getPieceAt(Pos $pos): ?Piece
    {
        return $this->squareCases[$pos->value];
    }

    public function setPieceAt(Pos $pos, Piece $piece): void
    {
        $this->squareCases[$pos->value] = $piece;
    }

    public function isOccupiedAt(Pos $pos): bool
    {
        return $this->getPieceAt($pos) !== null;
    }
}