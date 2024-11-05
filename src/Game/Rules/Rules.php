<?php

namespace App\Game\Rules;

use App\Game\Board;
use App\Game\Element\Meta\Color;
use App\Game\Element\Meta\Coordinates;
use App\Game\Element\Meta\PieceType;
use App\Game\Element\Meta\Pos;
use App\Game\Element\Piece\Bishop;
use App\Game\Element\Piece\King;
use App\Game\Element\Piece\Knight;
use App\Game\Element\Piece\Pawn;
use App\Game\Element\Piece\Piece;
use App\Game\Element\Piece\Queen;
use App\Game\Element\Piece\Rook;
use App\Game\Move;

final readonly class Rules
{
    private function __construct()
    {
    }

    /**
     * Check if the king of the given color is in check
     *
     * @param Board $board
     * @param Color $color
     * @return bool
     */
    public function kingIsInCheck(Board $board, Color $color): bool
    {
        $king = array_filter(
            $board->squareCases(),
            fn(Piece|null $piece) => $piece instanceof King && $piece->color()->match($color)
        );

        $kingPos = array_values($king)[0]->position();
        $movesList = $this->movesListOf($board, $color->opponent(), false);

        return $board->isAttackedAt($kingPos, $movesList);
    }

    /**
     * Return the list of moves for the given color
     *
     * @param Board $board
     * @param Color|null $color
     * @param bool $checkCastling Check if the king can castle (false for recursive calls when checking if the king is in check)
     *
     * @return array<Move>
     */
    public function movesListOf(Board $board, ?Color $color, bool $checkCastling = true): array
    {
        $color = $color === null ? $board->currentTrait() : $color;
        $moves = [];

        foreach ($board->squareCases() as $piece) {
            if ($piece === null || !$piece->color()->match($color)) {
                continue;
            }

            $pieceMoves = match (true) {
                $piece instanceof Pawn => $this->pawnMoves($board, $piece),
                $piece instanceof Rook => $this->rookMoves($board, $piece),
                $piece instanceof Knight => $this->knightMoves($board, $piece),
                $piece instanceof Bishop => $this->bishopMoves($board, $piece),
                $piece instanceof Queen => $this->queenMoves($board, $piece),
                $piece instanceof King => $this->kingMoves($board, $piece, $checkCastling),
                default => [],
            };

            $moves = array_merge($moves, $pieceMoves);
        }

        return $moves;
    }

    /**
     * Return the list of moves for a given pawn piece
     *
     * @param Board $board
     * @param Pawn $piece
     * @return array<Move>
     */
    private function pawnMoves(Board $board, Pawn $piece): array
    {
        $moves = [];
        $startPos = $piece->position();
        $color = $piece->color();
        $direction = $color->match(Color::WHITE) ? -8 : 8;

        // ONE STEP FORWARD
        $nextPos = $startPos->add($direction);

        if (!$board->isOccupiedAt($nextPos)) {
            if ($nextPos->isOnPromotionRow($color)) {
                $moves = array_merge($moves, $this->generatePawnPromotions($startPos, $nextPos));
            } else {
                $moves[] = Move::new($startPos, $nextPos);
            }

            // TWO STEPS FORWARD
            if (
                $startPos->isPawnStartingPos($piece->color()) &&
                !$board->isOccupiedAt($nextPos = $nextPos->add($direction))
            ) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        // CAPTURE MOVES
        /** @var Pos[] $captures */
        $captures = [
            $startPos->add($direction - 1),
            $startPos->add($direction + 1),
        ];

        foreach ($captures as $nextPos) {
            if ($nextPos->isOnPromotionRow($color)) {
                $moves = array_merge($moves, $this->generatePawnPromotions($startPos, $nextPos));
            } elseif ($board->isOccupiedAt($nextPos) && $board->getPieceAt($nextPos)->color()->match($color->opponent())) {
                $moves[] = Move::new($startPos, $nextPos);
            } elseif ($board->hasEnPassantCandidate() && $board->enPassant()->match($nextPos)) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        return $moves;
    }

    /**
     * Generate the list of pawn promotions moves for the given start and next positions
     *
     * @param Pos $startPos
     * @param Pos $nextPos
     * @return array<Move>
     */
    private function generatePawnPromotions(Pos $startPos, Pos $nextPos): array
    {
        return [
            Move::new($startPos, $nextPos, PieceType::QUEEN),
            Move::new($startPos, $nextPos, PieceType::ROOK),
            Move::new($startPos, $nextPos, PieceType::BISHOP),
            Move::new($startPos, $nextPos, PieceType::KNIGHT),
        ];
    }

    public static function new(): Rules
    {
        return new self();
    }

    /**
     * Return the list of moves for a given rook or a given queen piece (same moves)
     *
     * @param Board $board
     * @param Queen|Rook $piece
     * @return array<Move>
     */
    private function rookMoves(Board $board, Queen|Rook $piece): array
    {
        return $this->rectilinearMoves($board, Coordinates::ROOK_MOVES, $piece);
    }

    /**
     * Return the list of moves for a given piece that can move in a rectilinear way (rook, bishop, queen)
     *
     * @param Board $board
     * @param int[] $movesCoords The list of board coordinates to check
     * @param Piece $piece The piece to move
     * @return array<Move>
     */
    private function rectilinearMoves(Board $board, array $movesCoords, Piece $piece): array
    {
        $moves = [];

        $color = $piece->color();
        $opponentColor = $color->opponent();
        $startPos = $piece->position();

        foreach ($movesCoords as $coord) {
            for ($factor = 1; $factor < 8; $factor++) {
                $mailbox120Pos = $this->mailboxOf($startPos, $factor * $coord);
                if ($mailbox120Pos === -1) {
                    break;
                }

                $nextPos = Pos::fromIndex($mailbox120Pos);

                if ($board->isOccupiedAt($nextPos)) {
                    if ($board->getPieceAt($nextPos)->color()->match($opponentColor)) {
                        $moves[] = Move::new($startPos, $nextPos);
                    }

                    break;
                }

                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        return $moves;
    }

    /**
     * Return the mailbox120 index of the given position and coordinate
     *
     * NOTE: Using the Robert Hyatt mailbox system to determine the index of a position
     *
     * @param Pos $startPos
     * @param int $coord
     * @return int
     */
    private function mailboxOf(Pos $startPos, int $coord): int
    {
        return Coordinates::MAILBOX120[Coordinates::MAILBOX64[$startPos->value] + $coord];
    }

    /**
     * Return the list of moves for a given knight piece
     *
     * @param Board $board
     * @param Knight $knight
     * @return array<Move>
     */
    private function knightMoves(Board $board, Knight $knight): array
    {
        /** @var Move[] $moves */
        $moves = [];

        $movesCoords = Coordinates::KNIGHT_MOVES;
        $startPos = $knight->position();

        $color = $knight->color();
        $opponentColor = $color->opponent();

        foreach ($movesCoords as $coord) {
            $mailbox120Pos = $this->mailboxOf($startPos, $coord);
            if ($mailbox120Pos === -1) {
                continue;
            }

            $nextPos = Pos::fromIndex($mailbox120Pos);

            if (!$board->isOccupiedAt($nextPos) || $board->getPieceAt($nextPos)->color()->match($opponentColor)) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        return $moves;
    }

    /**
     * Return the list of moves for a given bishop or a given queen piece (same moves)
     *
     * @param Board $board
     * @param Bishop|Queen $piece
     * @return array<Move>
     */
    private function bishopMoves(Board $board, Bishop|Queen $piece): array
    {
        return $this->rectilinearMoves($board, Coordinates::BISHOP_MOVES, $piece);
    }

    /**
     * Return the list of moves for a given queen piece
     * NOTE: The queen moves are the combination of the rook and bishop moves
     *
     * @param Board $board
     * @param Queen $piece
     * @return array<Move>
     */
    private function queenMoves(Board $board, Queen $piece): array
    {
        return array_merge(
            $this->rookMoves($board, $piece),
            $this->bishopMoves($board, $piece)
        );
    }

    /**
     * Return the list of moves for a given king piece
     *
     * @param Board $board
     * @param King $king
     * @param bool $checkCastling Check if the king can castle (false for recursive calls when checking if the king is in check)
     *
     * @return array<Move>
     */
    private function kingMoves(Board $board, King $king, bool $checkCastling): array
    {
        /** @var Move[] $moves */
        $moves = [];

        $movesCoords = array_merge(Coordinates::ROOK_MOVES, Coordinates::BISHOP_MOVES);
        $startPos = $king->position();

        $color = $king->color();
        $opponentColor = $color->opponent();

        // Regular moves

        foreach ($movesCoords as $coord) {
            $mailbox120Pos = $this->mailboxOf($startPos, $coord);
            if ($mailbox120Pos === -1) {
                continue;
            }

            $nextPos = Pos::fromIndex($mailbox120Pos);

            if (!$board->isOccupiedAt($nextPos) || $board->getPieceAt($nextPos)->color()->match($opponentColor)) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        if ($king->hasAlreadyMoved() || !$checkCastling) {
            return $moves;
        }

        // Castling

        if ($this->kingCanCastle($board, $color, $startPos, Castle::KING_SIDE)) {
            $moves[] = Move::new($startPos, $color->match(Color::WHITE) ? Pos::G1 : Pos::G8);
        }


        if ($this->kingCanCastle($board, $color, $startPos, Castle::QUEEN_SIDE)) {
            $moves[] = Move::new($startPos, $color->match(Color::WHITE) ? Pos::C1 : Pos::C8);
        }

        return $moves;
    }

    /**
     * Check if the king of a given color can castle on the given side
     *
     * @param Board $board
     * @param Color $color
     * @param Pos $pos
     * @param Castle $side
     * @return bool
     */
    public function kingCanCastle(
        Board  $board,
        Color  $color,
        Pos    $pos,
        Castle $side
    ): bool
    {
        $opponent = $color->opponent();
        $movesList = $this->movesListOf($board, $opponent, false);

        if ($side->is(Castle::KING_SIDE)) {
            $kingSideRookPos = $color->match(Color::WHITE) ? Pos::H1 : Pos::H8;
            $kingSideRook = $board->getPieceAt($kingSideRookPos);

            if (
                $kingSideRook instanceof Rook &&
                !$kingSideRook->hasAlreadyMoved()
            ) {

                $kingSideCaseF = $color->match(Color::WHITE) ? Pos::F1 : Pos::F8;
                $kingSideCaseG = $color->match(Color::WHITE) ? Pos::G1 : Pos::G8;

                return !$board->isOccupiedAt($kingSideCaseF) &&
                    !$board->isAttackedAt($kingSideCaseF, $movesList) &&
                    !$board->isOccupiedAt($kingSideCaseG) &&
                    !$board->isAttackedAt($kingSideCaseG, $movesList) &&
                    !$board->isAttackedAt($pos, $movesList);
            }

            return false;
        }

        $queenSideRookPos = $color->match(Color::WHITE) ? Pos::A1 : Pos::A8;
        $queenSideRook = $board->getPieceAt($queenSideRookPos);

        if ($queenSideRook instanceof Rook && !$queenSideRook->hasAlreadyMoved()) {
            $queenSideCaseB = $color->match(Color::WHITE) ? Pos::B1 : Pos::B8;
            $queenSideCaseC = $color->match(Color::WHITE) ? Pos::C1 : Pos::C8;
            $queenSideCaseD = $color->match(Color::WHITE) ? Pos::D1 : Pos::D8;

            return !$board->isOccupiedAt($queenSideCaseB) &&
                !$board->isOccupiedAt($queenSideCaseC) &&
                !$board->isAttackedAt($queenSideCaseC, $movesList) &&
                !$board->isOccupiedAt($queenSideCaseD) &&
                !$board->isAttackedAt($queenSideCaseD, $movesList) &&
                !$board->isAttackedAt($pos, $movesList);
        }

        return false;
    }
}