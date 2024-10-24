<?php

namespace App\Engine;

use App\Element\Board;
use App\Element\Meta\Color;
use App\Element\Meta\PieceType;
use App\Element\Meta\Pos;
use Exception;

final class Rules
{
    /**
     * @throws Exception
     */
    public static function kingCanCastle(
        Board $board,
        Color $currentColor,
        Pos $pos,
        CastleSide $side
    ): bool
    {
        $opponent = $currentColor->opponent();

        if ($side->is(CastleSide::KING_SIDE)) {
            $kingSideRookPos = $currentColor->is(Color::WHITE) ? Pos::H1 : Pos::H8;
            $kingSideRook = $board->getPieceAt($kingSideRookPos);

            if (
                $kingSideRook !== null &&
                $kingSideRook->isInstanceOf(PieceType::ROOK) &&
                !$kingSideRook->hasMoved()
            ) {

                $kingSidePathF = $currentColor->is(Color::WHITE) ? Pos::F1 : Pos::F8;
                $kingSidePathG = $currentColor->is(Color::WHITE) ? Pos::G1 : Pos::G8;

                return !$board->isOccupiedAt($kingSidePathF) &&
                    !$board->isAttackedAt($kingSidePathF, $opponent) &&
                    !$board->isOccupiedAt($kingSidePathG) &&
                    !$board->isAttackedAt($kingSidePathG, $opponent) &&
                    !$board->isAttackedAt($pos, $opponent);
            }

            return false;
        }

        $queenSideRookPos = $currentColor->is(Color::WHITE) ? Pos::A1 : Pos::A8;
        $queenSideRook = $board->getPieceAt($queenSideRookPos);

        if (
            $queenSideRook !== null &&
            $queenSideRook->isInstanceOf(PieceType::ROOK) &&
            !$queenSideRook->hasMoved()
        ) {

            $queenSidePathB = $currentColor->is(Color::WHITE) ? Pos::B1 : Pos::B8;
            $queenSidePathC = $currentColor->is(Color::WHITE) ? Pos::C1 : Pos::C8;
            $queenSidePathD = $currentColor->is(Color::WHITE) ? Pos::D1 : Pos::D8;

            return !$board->isOccupiedAt($queenSidePathB) &&
                !$board->isOccupiedAt($queenSidePathC) &&
                !$board->isAttackedAt($queenSidePathC, $opponent) &&
                !$board->isOccupiedAt($queenSidePathD) &&
                !$board->isAttackedAt($queenSidePathD, $opponent) &&
                !$board->isAttackedAt($pos, $opponent);
        }

        return false;
    }
}