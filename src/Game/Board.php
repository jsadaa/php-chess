<?php

declare(strict_types=1);

namespace App\Game;

use App\Exception\IllegalMove;
use App\Game\Element\Meta\Color;
use App\Game\Element\Meta\PieceType;
use App\Game\Element\Meta\Pos;
use App\Game\Element\Piece\Bishop;
use App\Game\Element\Piece\King;
use App\Game\Element\Piece\Knight;
use App\Game\Element\Piece\Pawn;
use App\Game\Element\Piece\Piece;
use App\Game\Element\Piece\Queen;
use App\Game\Element\Piece\Rook;
use App\Game\Rules\CastleSide;
use App\Game\Rules\MoveReference;
use Exception;

final class Board
{
    /** @var array<Piece|null> $squareCases  */
    private array $squareCases = [];
    /** @var int[] $MAILBOX64  */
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
    /** @var int[] $MAILBOX120  */
    private const array MAILBOX120 = [
        -1, -1, -1, -1, -1, -1, -1, -1, -1, -1,
        -1, -1, -1, -1, -1, -1, -1, -1, -1, -1,
        -1,  0,  1,  2,  3,  4,  5,  6,  7, -1,
        -1,  8,  9, 10, 11, 12, 13, 14, 15, -1,
        -1, 16, 17, 18, 19, 20, 21, 22, 23, -1,
        -1, 24, 25, 26, 27, 28, 29, 30, 31, -1,
        -1, 32, 33, 34, 35, 36, 37, 38, 39, -1,
        -1, 40, 41, 42, 43, 44, 45, 46, 47, -1,
        -1, 48, 49, 50, 51, 52, 53, 54, 55, -1,
        -1, 56, 57, 58, 59, 60, 61, 62, 63, -1,
        -1, -1, -1, -1, -1, -1, -1, -1, -1, -1,
        -1, -1, -1, -1, -1, -1, -1, -1, -1, -1,
    ];
    private Color $currentSide = Color::WHITE;
    private ?Pos $enPassant = null;
    private int $ply = 0;
    private ?Move $lastMove = null;

    private function __construct()
    {
    }

    public static function new(): self
    {
        return new self();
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
            null, null, null, null, null, null, null, null,
            null, null, null, null, null, null, null, null,
            null, null, null, null, null, null, null, null,
            null, null, null, null, null, null, null, null,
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

    /** @return array<Piece|null> */
    public function squareCases(): array
    {
        return $this->squareCases;
    }

    public function getPieceAt(Pos $pos): ?Piece
    {
        return $this->squareCases[$pos->value];
    }

    public function setPieceAt(Pos $pos, ?Piece $piece): ?Piece
    {
        $piece?->moveTo($pos);
        $this->squareCases[$pos->value] = $piece;

        return $piece;
    }

    public function isOccupiedAt(Pos $pos): bool
    {
        return $this->getPieceAt($pos) !== null;
    }

    public function currentColor(): Color
    {
        return $this->currentSide;
    }

    public function isAttackedAt(Pos $pos, Color $opponent): bool
    {
        $movesList = $this->movesListOf($opponent, false);

        foreach ($movesList as $move) {
            if ($move->to()->isAt($pos)) {
                return true;
            }
        }

        return false;
    }

    private function hasEnPassantCandidate(): bool
    {
        return $this->enPassant() !== null;
    }

    private function enPassant(): ?Pos
    {
        return $this->enPassant;
    }

    private function setEnPassantCandidate(?Pos $pos): void
    {
        $this->enPassant = $pos;
    }

    public function setLastMove(Move $move): void
    {
        $this->lastMove = $move;
    }

    public function lastMove(): ?Move
    {
        return $this->lastMove;
    }

    private function halfMove(): void
    {
        $this->ply++;
    }

    public function changeTrait(): void
    {
        $this->currentSide = $this->currentSide->opponent();
    }

    /**
     * @param Pos $startPos
     * @param int $delta
     * @return int
     */
    private function mailboxOf(Pos $startPos, int $delta): int
    {
        return self::MAILBOX120[self::MAILBOX64[$startPos->value] + $delta];
    }

    // Moves generation

    /**
     * @return array<Move>
     */
    public function movesListOf(?Color $color, bool $checkCastling = true): array
    {
        $color = $color === null ? $this->currentColor() : $color;
        $moves = [];

        foreach ($this->squareCases() as $piece) {
            if ($piece === null || !$piece->color()->is($color)) {
                continue;
            }

            $pieceMoves = match (true) {
                $piece instanceof Pawn => $this->pawnMoves($piece),
                $piece instanceof Rook => $this->rookMoves($piece),
                $piece instanceof Knight => $this->knightMoves($piece),
                $piece instanceof Bishop => $this->bishopMoves($piece),
                $piece instanceof Queen => $this->queenMoves($piece),
                $piece instanceof King => $this->kingMoves($piece, $checkCastling),
                default => [],
            };

            $moves = array_merge($moves, $pieceMoves);
        }

        return $moves;
    }

    /**
     * @return array<Move>
     */
    private function kingMoves(King $king, bool $checkCastling): array
    {
        /** @var Move[] $moves */
        $moves = [];

        $movesDeltas = array_merge(MoveReference::ROOK, MoveReference::BISHOP);
        $startPos = $king->position();

        $color = $king->color();
        $opponentColor = $color->opponent();

        // Regular moves

        foreach ($movesDeltas as $delta) {
            $mailbox120Pos = $this->mailboxOf($startPos, $delta);
            if ($mailbox120Pos === - 1) {
                continue;
            }

            $nextPos = Pos::fromIndex($mailbox120Pos);

            if (!$this->isOccupiedAt($nextPos) || $this->getPieceAt($nextPos)->color()->is($opponentColor)) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        if ($king->hasAlreadyMoved() || !$checkCastling) {
            return $moves;
        }

        // Castling

        if ($this->kingCanCastle($color, $startPos, CastleSide::KING_SIDE)) {
            $moves[] = Move::new($startPos, $color->is(Color::WHITE) ? Pos::G1 : Pos::G8);
        }


        if ($this->kingCanCastle($color, $startPos, CastleSide::QUEEN_SIDE)) {
            $moves[] = Move::new($startPos, $color->is(Color::WHITE) ? Pos::C1 : Pos::C8);
        }

        return $moves;
    }

    /**
     * @return array<Move>
     */
    private function rookMoves(Queen|Rook $piece): array
    {
        return $this->rectilinearMoves(MoveReference::ROOK, $piece);
    }

    /**
     * @param Knight $knight
     * @return array<Move>
     */
    private function knightMoves(Knight $knight): array
    {
        /** @var Move[] $moves */
        $moves = [];

        $movesDeltas = MoveReference::KNIGHT;
        $startPos = $knight->position();

        $color = $knight->color();
        $opponentColor = $color->opponent();

        foreach ($movesDeltas as $delta) {
            $mailbox120Pos = $this->mailboxOf($startPos, $delta);
            if ($mailbox120Pos === - 1) {
                continue;
            }

            $nextPos = Pos::fromIndex($mailbox120Pos);

            if (!$this->isOccupiedAt($nextPos) || $this->getPieceAt($nextPos)->color()->is($opponentColor)) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        return $moves;
    }

    /**
     * @param Bishop|Queen $piece
     * @return array<Move>
     */
    private function bishopMoves(Bishop|Queen $piece): array {
        return $this->rectilinearMoves(MoveReference::BISHOP, $piece);
    }

    /**
     * @param array $movesDeltas
     * @param Piece $piece
     * @return array<Move>
     */
    private function rectilinearMoves(array $movesDeltas, Piece $piece): array
    {
        $moves = [];

        $color = $piece->color();
        $opponentColor = $color->opponent();
        $startPos = $piece->position();

        foreach ($movesDeltas as $delta) {
            for ($factor = 1; $factor < 8; $factor++) {
                $mailbox120Pos = $this->mailboxOf($startPos, $factor * $delta);
                if ($mailbox120Pos === -1) {
                    break;
                }

                $nextPos = Pos::fromIndex($mailbox120Pos);

                if ($this->isOccupiedAt($nextPos)) {
                    if ($this->getPieceAt($nextPos)->color()->is($opponentColor)) {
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
     * @param Queen $piece
     * @return array<Move>
     */
    private function queenMoves(Queen $piece): array
    {
        return array_merge(
            $this->rookMoves($piece),
            $this->bishopMoves($piece)
        );
    }

    /**
     * @param Pawn $piece
     * @return array<Move>
     */
    private function pawnMoves(Pawn $piece): array
    {
        $moves = [];
        $startPos = $piece->position();
        $color = $piece->color();
        $direction = $color->is(Color::WHITE) ? -8 : 8;

        // ONE STEP FORWARD
        $nextPos = $startPos->add($direction);

        if (!$this->isOccupiedAt($nextPos)) {
            if ($nextPos->isOnPromotionRow($color)) {
                $moves = array_merge($moves, $this->generatePawnPromotions($startPos, $nextPos));
            } else {
                $moves[] = Move::new($startPos, $nextPos);
            }

            // TWO STEPS FORWARD
            if (!$piece->hasAlreadyMoved() && !$this->isOccupiedAt($nextPos = $nextPos->add($direction))) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        /** @var Pos[] $captures */
        $captures = [
            $startPos->add($direction - 1),
            $startPos->add($direction + 1),
        ];

        foreach ($captures as $nextPos) {
            if ($nextPos->isOnPromotionRow($color)) {
                $moves = array_merge($moves, $this->generatePawnPromotions($startPos, $nextPos));
            } elseif ($this->isOccupiedAt($nextPos) && $this->getPieceAt($nextPos)->color()->is($color->opponent())) {
                $moves[] = Move::new($startPos, $nextPos);
            } elseif ($this->hasEnPassantCandidate() && $this->enPassant()->isAt($nextPos)) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        return $moves;
    }

    private function generatePawnPromotions(Pos $startPos, Pos $nextPos): array
    {
        return [
            Move::new($startPos, $nextPos, PieceType::QUEEN),
            Move::new($startPos, $nextPos, PieceType::ROOK),
            Move::new($startPos, $nextPos, PieceType::BISHOP),
            Move::new($startPos, $nextPos, PieceType::KNIGHT),
        ];
    }

    // Apply Move

    /**
     * @throws Exception
     */
    public function applyMove(Move $move, bool $promote = false): bool
    {
        $startPos = $move->from();
        $nextPos = $move->to();
        $boardState = clone $this;

        if (!$this->isOccupiedAt($startPos)) {
            throw new IllegalMove('Illegal move: no piece at start position');
        }

        $playingPiece = $this->getPieceAt($startPos);
        //$takenPiece = $this->getPieceAt($nextPos);

        $playingPiece = $this->setPieceAt($nextPos, $playingPiece);
        $this->setPieceAt($startPos, null);

        # PAWN EN PASSANT RULES

        if ($playingPiece instanceof Pawn) {
            $color = $playingPiece->color();
            $direction = $color->is(Color::WHITE) ? -8 : 8;

            if ($this->hasEnPassantCandidate() && $this->enPassant()->isAt($nextPos)) {
                $opponentPawnPos = $nextPos->add(-$direction);
                //$takenPiece = $this->getPieceAt($opponentPawnPos);
                $this->setPieceAt($opponentPawnPos, null);
            }

            if ($startPos->isPawnStartingPos($color) && $nextPos->isAt($startPos->add(2 * $direction))) {
                $this->setEnPassantCandidate($startPos->add($direction));
            } else {
                $this->setEnPassantCandidate(null);
            }
        } else {
            $this->setEnPassantCandidate(null);
        }

        # KING CASTLING RULES

        if ($playingPiece instanceof King) {
            if (
                $playingPiece->color()->is(Color::WHITE) &&
                $nextPos->isCastlingTargetPos(Color::WHITE, CastleSide::QUEEN_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::A1);
                $this->setPieceAt(Pos::D1, $rook);
                $this->setPieceAt(Pos::A1, null);
            }

            if (
                $playingPiece->color()->is(Color::WHITE) &&
                $nextPos->isCastlingTargetPos(Color::WHITE, CastleSide::KING_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::H1);
                $this->setPieceAt(Pos::F1, $rook);
                $this->setPieceAt(Pos::H1, null);
            }

            if (
                $playingPiece->color()->is(Color::BLACK) &&
                $nextPos->isCastlingTargetPos(Color::BLACK, CastleSide::QUEEN_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::A8);
                $this->setPieceAt(Pos::D8, $rook);
                $this->setPieceAt(Pos::A8, null);
            }

            if (
                $playingPiece->color()->is(Color::BLACK) &&
                $nextPos->isCastlingTargetPos(Color::BLACK, CastleSide::KING_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::H8);
                $this->setPieceAt(Pos::F8, $rook);
                $this->setPieceAt(Pos::H8, null);
            }
        }

        # PAWN PROMOTION RULES

        if ($move->isPromotion() && $playingPiece instanceof Pawn && $promote) {
            $this->setPieceAt($nextPos, $playingPiece->promoteTo($move->promotion()));
        }

        # CHECK IF THE KING IS IN CHECK

        if ($this->kingIsInCheck($playingPiece->color())) {
            $this->undoMove($boardState);
            return false;
        }

        # NEXT TURN

        $this->halfMove();
        $this->changeTrait();
        $this->setLastMove($move);

        // TODO: Add history

        return true;
    }

    public function undoMove(Board $copy): void
    {
        $this->squareCases = $copy->squareCases;
        $this->currentSide = $copy->currentSide;
        $this->enPassant = $copy->enPassant;
        $this->ply = $copy->ply;
    }

    /**
     * @throws Exception
     */
    private function kingIsInCheck(Color $color): bool
    {
        $king = array_filter(
            $this->squareCases(),
            fn(Piece|null $piece) => $piece instanceof King && $piece->color()->is($color)
        );

        if (empty($king)) {
            // for prepared games
            return false;
        }

        $kingPos = array_values($king)[0]->position();

        return $this->isAttackedAt($kingPos, $color->opponent());
    }

    public function kingCanCastle(
        Color $currentColor,
        Pos $pos,
        CastleSide $side
    ): bool
    {
        $opponent = $currentColor->opponent();

        if ($side->is(CastleSide::KING_SIDE)) {
            $kingSideRookPos = $currentColor->is(Color::WHITE) ? Pos::H1 : Pos::H8;
            $kingSideRook = $this->getPieceAt($kingSideRookPos);

            if (
                $kingSideRook instanceof Rook &&
                !$kingSideRook->hasAlreadyMoved()
            ) {

                $kingSidePathF = $currentColor->is(Color::WHITE) ? Pos::F1 : Pos::F8;
                $kingSidePathG = $currentColor->is(Color::WHITE) ? Pos::G1 : Pos::G8;

                return !$this->isOccupiedAt($kingSidePathF) &&
                    !$this->isAttackedAt($kingSidePathF, $opponent) &&
                    !$this->isOccupiedAt($kingSidePathG) &&
                    !$this->isAttackedAt($kingSidePathG, $opponent) &&
                    !$this->isAttackedAt($pos, $opponent);
            }

            return false;
        }

        $queenSideRookPos = $currentColor->is(Color::WHITE) ? Pos::A1 : Pos::A8;
        $queenSideRook = $this->getPieceAt($queenSideRookPos);

        if (
            $queenSideRook instanceof Rook &&
            !$queenSideRook->hasAlreadyMoved()
        ) {

            $queenSidePathB = $currentColor->is(Color::WHITE) ? Pos::B1 : Pos::B8;
            $queenSidePathC = $currentColor->is(Color::WHITE) ? Pos::C1 : Pos::C8;
            $queenSidePathD = $currentColor->is(Color::WHITE) ? Pos::D1 : Pos::D8;

            return !$this->isOccupiedAt($queenSidePathB) &&
                !$this->isOccupiedAt($queenSidePathC) &&
                !$this->isAttackedAt($queenSidePathC, $opponent) &&
                !$this->isOccupiedAt($queenSidePathD) &&
                !$this->isAttackedAt($queenSidePathD, $opponent) &&
                !$this->isAttackedAt($pos, $opponent);
        }

        return false;
    }
}