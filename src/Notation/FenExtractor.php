<?php

declare(strict_types=1);

namespace App\Notation;

use App\Game\Element\Meta\Color;
use App\Game\Element\Meta\Pos;
use App\Game\Element\Piece\Bishop;
use App\Game\Element\Piece\King;
use App\Game\Element\Piece\Knight;
use App\Game\Element\Piece\Pawn;
use App\Game\Element\Piece\Piece;
use App\Game\Element\Piece\Queen;
use App\Game\Element\Piece\Rook;

final readonly class FenExtractor
{
    /**
     * Validate a FEN string
     *
     * @param string $fen
     * @return bool
     */
    public static function validate(string $fen): bool
    {
        $fields = explode(' ', $fen);
        if (count($fields) !== 6) {
            return false;
        }

        [
            $piecesPositions,
            $activeColor,
            $castlingAvailability,
            $enPassantTarget,
            $halfmoveClock,
            $fullmoveNumber
        ] = $fields;

        $ranks = explode('/', $piecesPositions);
        if (count($ranks) !== 8) {
            return false;
        }

        foreach ($ranks as $rank) {
            $sqCount = 0;
            $len = strlen($rank);
            for ($i = 0; $i < $len; $i++) {
                $char = $rank[$i];
                if (ctype_digit($char)) {
                    $sqCount += intval($char);
                } elseif (preg_match('/[rnbqkpRNBQKP]/', $char)) {
                    $sqCount += 1;
                } else {
                    return false;
                }
            }
            if ($sqCount !== 8) {
                return false;
            }
        }

        if (!in_array($activeColor, ['w', 'b'])) {
            return false;
        }

        if (!preg_match('/^(K?Q?k?q?|-)$/', $castlingAvailability)) {
            return false;
        }

        if (!preg_match('/^(-|[a-h][3|6])$/', $enPassantTarget)) {
            return false;
        }

        if (!ctype_digit($halfmoveClock)) {
            return false;
        }

        if (!ctype_digit($fullmoveNumber)) {
            return false;
        }

        return true;
    }

    /**
     * Extract properties from a FEN string
     *
     * @param string $fen
     * @return array{
     *     pieces: array<Piece|null>,
     *     trait: Color,
     *     enPassant: Pos|null,
     *     halfmove: int,
     *     fullmove: int
     * }
     */
    public static function properties(string $fen): array
    {
        $fields = explode(' ', $fen);
        [
            $piecesPositions,
            $activeColor,
            $castlingAvailability,
            $enPassantTarget,
            $halfmoveClock,
            $fullmoveNumber
        ] = $fields;

        $ranks = explode('/', $piecesPositions);
        $pieces = [];

        foreach ($ranks as $rankIndex => $rank) {
            $fileIndex = 0;
            $len = strlen($rank);
            for ($i = 0; $i < $len; $i++) {
                $char = $rank[$i];
                if (ctype_digit($char)) {
                    $fileIndex += intval($char);
                    for ($j = 0; $j < intval($char); $j++) {
                        $pieces[] = null;
                    }
                } elseif (preg_match('/[rnbqkpRNBQKP]/', $char)) {
                    $color = ctype_upper($char) ? Color::WHITE : Color::BLACK;
                    $piece = match (strtoupper($char)) {
                        'P' => Pawn::new($color, Pos::fromString(chr(97 + $fileIndex) . (8 - $rankIndex))),
                        'N' => Knight::new($color, Pos::fromString(chr(97 + $fileIndex) . (8 - $rankIndex))),
                        'B' => Bishop::new($color, Pos::fromString(chr(97 + $fileIndex) . (8 - $rankIndex))),
                        'R' => Rook::new($color, Pos::fromString(chr(97 + $fileIndex) . (8 - $rankIndex))),
                        'Q' => Queen::new($color, Pos::fromString(chr(97 + $fileIndex) . (8 - $rankIndex))),
                        'K' => King::new($color, Pos::fromString(chr(97 + $fileIndex) . (8 - $rankIndex))),
                    };
                    $pieces[] = $piece;
                    $fileIndex++;
                }
            }
        }

        $rooks = array_filter($pieces, fn($piece) => $piece instanceof Rook);
        $kings = array_filter($pieces, fn($piece) => $piece instanceof King);

        if (!str_contains($castlingAvailability, 'K')) {
            $whiteKing = array_filter($kings, fn(Piece|null $king) => $king->color() === Color::WHITE);
            $whiteKing = array_values($whiteKing)[0] ?? null;
            $whiteKing?->firstMove();
        }

        if (!str_contains($castlingAvailability, 'Q')) {
            $whiteQueenRook = array_filter(
                $rooks,
                fn(Piece|null $rook) => $rook->color()->match(Color::WHITE) && $rook->position()->match(Pos::A1)
            );
            $whiteQueenRook = array_values($whiteQueenRook)[0] ?? null;
            $whiteQueenRook?->firstMove();
        }

        if (!str_contains($castlingAvailability, 'k')) {
            $blackKing = array_filter($kings, fn(Piece|null $king) => $king->color() === Color::BLACK);
            $blackKing = array_values($blackKing)[0] ?? null;
            $blackKing?->firstMove();
        }

        if (!str_contains($castlingAvailability, 'q')) {
            $blackQueenRook = array_filter(
                $rooks,
                fn(Piece|null $rook) => $rook->color()->match(Color::BLACK) && $rook->position()->match(Pos::A8)
            );
            $blackQueenRook = array_values($blackQueenRook)[0] ?? null;
            $blackQueenRook?->firstMove();
        }

        return [
            'pieces' => $pieces,
            'trait' => $activeColor === 'w' ? Color::WHITE : Color::BLACK,
            'enPassant' => $enPassantTarget === '-' ? null : Pos::fromString($enPassantTarget),
            'halfmove' => intval($halfmoveClock),
            'fullmove' => intval($fullmoveNumber)
        ];
    }
}