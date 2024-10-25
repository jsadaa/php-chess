<?php

declare(strict_types=1);

namespace App\Element;

use App\Element\Meta\PieceType;
use App\Element\Meta\Pos;
use App\Element\Meta\Color;
use App\Element\Piece\Bishop;
use App\Element\Piece\King;
use App\Element\Piece\Knight;
use App\Element\Piece\Pawn;
use App\Element\Piece\Piece;
use App\Element\Piece\Queen;
use App\Element\Piece\Rook;
use App\Engine\CastleSide;
use App\Engine\Move;
use App\Engine\Rules;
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

    public function setPieceAt(Pos $pos, Piece $piece): void
    {
        $this->squareCases[$pos->value] = $piece;
    }

    public function isOccupiedAt(Pos $pos): bool
    {
        return $this->getPieceAt($pos) !== null;
    }

    public function currentColor(): Color
    {
        return $this->currentSide;
    }

    /**
     * @throws Exception
     */
    public function isAttackedAt(Pos $pos, Color $opponent): bool
    {

        $movesList = $this->movesListOf($opponent);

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

    /**
     * @param Pos $startPos
     * @param int $delta
     * @return int
     */
    private function mailbox120Pos(Pos $startPos, int $delta): int
    {
        return self::MAILBOX120[self::MAILBOX64[$startPos->toMailbox64()] + $delta];
    }

    // Moves generation

    /** @return array<Move>
     * @throws Exception
     */
    public function movesListOf(?Color $color): array
    {
        $color = $color === null ? $this->currentColor() : $color;
        $moves = [];

        foreach ($this->squareCases() as $piece) {
            if ($piece === null || !$piece->color()->is($color)) {
                continue;
            }

            $pieceMoves = match (true) {
                $piece instanceof Pawn => $this->pawnMoves($piece->position()),
                $piece instanceof Rook => $this->rookMoves($piece->position()),
                $piece instanceof Knight => $this->knightMoves($piece->position()),
                $piece instanceof Bishop => $this->bishopMoves($piece->position()),
                $piece instanceof Queen => $this->queenMoves($piece->position()),
                $piece instanceof King => $this->kingMoves($piece->position()),
                default => [],
            };

            $moves = array_merge($moves, $pieceMoves);
        }

        return $moves;
    }

    /**
     * @return array<Move>
     * @throws Exception
     */
    private function kingMoves(Pos $startPos): array
    {
        /** @var Move[] $moves */
        $moves = [];

        $movesDeltas = array_merge(Rules::ROOK_MOVES, Rules::BISHOP_MOVES);
        $currentPiece = $this->getPieceAt($startPos);

        if ($currentPiece === null || !$currentPiece->isInstanceOf(PieceType::KING)) {
            $entity = $currentPiece === null ? 'empty' : $currentPiece::class;
            throw new Exception('Invalid piece type for king moves. detected: ' . $entity);
        }

        $currentColor = $this->currentColor();
        $opponentColor = $currentColor->opponent();

        // Regular moves

        foreach ($movesDeltas as $delta) {
            $mailbox120Pos = $this->mailbox120Pos($startPos, $delta);
            if ($mailbox120Pos === - 1) {
                continue;
            }

            $nextPos = Pos::fromMailbox120($mailbox120Pos);

            if (
                !$this->isOccupiedAt($nextPos) &&
                $this->getPieceAt($nextPos)->color()->is($opponentColor)
            ) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        if ($currentPiece->isAttacked() || $currentPiece->hasMoved()) {
            return $moves;
        }

        // Castling

        if (Rules::kingCanCastle($this, $currentColor, $startPos, CastleSide::KING_SIDE)) {
            $moves[] = Move::new($startPos, $currentColor->is(Color::WHITE) ? Pos::G1 : Pos::G8);
        }


        if (Rules::kingCanCastle($this, $currentColor, $startPos, CastleSide::QUEEN_SIDE)) {
            $moves[] = Move::new($startPos, $currentColor->is(Color::WHITE) ? Pos::C1 : Pos::C8);
        }

        return $moves;
    }

    /**
     * @return array<Move>
     * @throws Exception
     */
    private function rookMoves(Pos $startPos): array
    {
        $movesDeltas = Rules::ROOK_MOVES;
        $currentPiece = $this->getPieceAt($startPos);

        if ($currentPiece === null || !$currentPiece->isInstanceOf(PieceType::ROOK)) {
            $entity = $currentPiece === null ? 'empty' : $currentPiece::class;
            throw new Exception('Invalid piece type for rook moves. detected: ' . $entity);
        }

        return $this->rectilinearMoves($movesDeltas, $startPos);
    }

    /**
     * @param Pos $startPos
     * @return array<Move>
     * @throws Exception
     */
    private function knightMoves(Pos $startPos): array
    {
        /** @var Move[] $moves */
        $moves = [];

        $movesDeltas = Rules::KNIGHT_MOVES;
        $currentPiece = $this->getPieceAt($startPos);

        if ($currentPiece === null || !$currentPiece->isInstanceOf(PieceType::KNIGHT)) {
            $entity = $currentPiece === null ? 'empty' : $currentPiece::class;
            throw new Exception('Invalid piece type for knight moves. detected: ' . $entity);
        }

        $currentColor = $this->currentColor();
        $opponentColor = $currentColor->opponent();

        foreach ($movesDeltas as $delta) {
            $mailbox120Pos = $this->mailbox120Pos($startPos, $delta);
            if ($mailbox120Pos === - 1) {
                continue;
            }

            $nextPos = Pos::fromMailbox120($mailbox120Pos);

            if (
                !$this->isOccupiedAt($nextPos) ||
                $this->getPieceAt($nextPos)->color()->is($opponentColor)
            ) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        return $moves;
    }

    /**
     * @param Pos $startPos
     * @return array<Move>
     * @throws Exception
     */
    private function bishopMoves(Pos $startPos): array {
        $movesDeltas = Rules::BISHOP_MOVES;
        $currentPiece = $this->getPieceAt($startPos);

        if ($currentPiece === null || !$currentPiece->isInstanceOf(PieceType::BISHOP)) {
            $entity = $currentPiece === null ? 'empty' : $currentPiece::class;
            throw new Exception('Invalid piece type for bishop moves. detected: ' . $entity);
        }

        return $this->rectilinearMoves($movesDeltas, $startPos);
    }

    /**
     * @param array $movesDeltas
     * @param Pos $startPos
     * @return array
     */
    private function rectilinearMoves(array $movesDeltas, Pos $startPos): array
    {
        /** @var Move[] $moves */
        $moves = [];

        $currentColor = $this->currentColor();
        $opponentColor = $currentColor->opponent();

        $count = count($movesDeltas);

        for ($index = 0, $factor = 1; $index < $count; $index++, $factor++) {
            $mailbox120Pos = $this->mailbox120Pos($startPos, ($index * $factor));
            if ($mailbox120Pos === -1) {
                continue;
            }

            $nextPos = Pos::fromMailbox120($mailbox120Pos);

            if (
                !$this->isOccupiedAt($nextPos) ||
                $this->getPieceAt($nextPos)->color()->is($opponentColor)
            ) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        return $moves;
    }

    /**
     * @param Pos $startPos
     * @return array<Move>
     * @throws Exception
     */
    private function queenMoves(Pos $startPos): array
    {
        $currentPiece = $this->getPieceAt($startPos);

        if ($currentPiece === null || !$currentPiece->isInstanceOf(PieceType::QUEEN)) {
            $entity = $currentPiece === null ? 'empty' : $currentPiece::class;
            throw new Exception('Invalid piece type for queen moves. detected: ' . $entity);
        }

        return array_merge(
            $this->rookMoves($startPos),
            $this->bishopMoves($startPos)
        );
    }

    /**
     * @param Pos $startPos
     * @return array<Move>
     * @throws Exception
     */
    private function pawnMoves(Pos $startPos): array
    {
        /** @var Move[] $moves */
        $moves = [];

        $currentPiece = $this->getPieceAt($startPos);

        if ($currentPiece === null || !$currentPiece->isInstanceOf(PieceType::PAWN)) {
            $entity = $currentPiece === null ? 'empty' : $currentPiece::class;
            throw new Exception('Invalid piece type for pawn moves. detected: ' . $entity);
        }

        # WHITE PAWN

        if ($currentPiece->color()->is(Color::WHITE)) {
            # UPPER SQUARE
            $mailbox120Pos = $this->mailbox120Pos($startPos, (-10));
            $nextPos = Pos::fromMailbox120($mailbox120Pos);

            // If the pawn has arrived at the last rank, it must be promoted
            if ($mailbox120Pos !== - 1 && !$this->isOccupiedAt($nextPos)) {
                if ($mailbox120Pos < 8) {
                    $moves[] = Move::new($startPos, $nextPos, PieceType::QUEEN);
                    $moves[] = Move::new($startPos, $nextPos, PieceType::ROOK);
                    $moves[] = Move::new($startPos, $nextPos, PieceType::BISHOP);
                    $moves[] = Move::new($startPos, $nextPos, PieceType::KNIGHT);
                } else {
                    $moves[] = Move::new($startPos, $nextPos);
                }
            }

            # SECOND UPPER SQUARE (if the pawn has not moved yet)
            if (!$currentPiece->hasMoved()) {
                $mailbox120Pos = $this->mailbox120Pos($startPos, (-20));

                $nextPos = Pos::fromMailbox120($mailbox120Pos);

                if ($mailbox120Pos !== - 1 && !$this->isOccupiedAt($nextPos)) {
                    $moves[] = Move::new($startPos, $nextPos);
                }
            }

            # CAPTURE UPPER LEFT
            $mailbox120Pos = $this->mailbox120Pos($startPos, (-11));

            if ($mailbox120Pos !== -1) {
                $nextPos = Pos::fromMailbox120($mailbox120Pos);
                $moves[] = array_merge(
                    $moves,
                    $this->pawnCapturesMoves(
                        Color::WHITE,
                        $mailbox120Pos,
                        $startPos,
                        $nextPos
                    )
                );
            }

            # CAPTURE UPPER RIGHT
            $mailbox120Pos = $this->mailbox120Pos($startPos, (-9));

            if ($mailbox120Pos !== -1) {
                $nextPos = Pos::fromMailbox120($mailbox120Pos);
                $moves[] = array_merge(
                    $moves,
                    $this->pawnCapturesMoves(
                        Color::WHITE,
                        $mailbox120Pos,
                        $startPos,
                        $nextPos
                    )
                );
            }

            return $moves;
        }

        # BLACK PAWN

        # LOWER SQUARE
        $mailbox120Pos = $this->mailbox120Pos($startPos, 10);
        $nextPos = Pos::fromMailbox120($mailbox120Pos);

        // If the pawn has arrived at the last rank, it must be promoted
        if ($mailbox120Pos !== - 1 && !$this->isOccupiedAt($nextPos)) {
            if ($mailbox120Pos > 55) {
                $moves[] = Move::new($startPos, $nextPos, PieceType::QUEEN);
                $moves[] = Move::new($startPos, $nextPos, PieceType::ROOK);
                $moves[] = Move::new($startPos, $nextPos, PieceType::BISHOP);
                $moves[] = Move::new($startPos, $nextPos, PieceType::KNIGHT);
            } else {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        # SECOND LOWER SQUARE (if the pawn has not moved yet)
        if (!$currentPiece->hasMoved()) {
            $mailbox120Pos = $this->mailbox120Pos($startPos, 20);
            $nextPos = Pos::fromMailbox120($mailbox120Pos);

            if ($mailbox120Pos !== - 1 && !$this->isOccupiedAt($nextPos)) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        # CAPTURE LOWER LEFT
        $mailbox120Pos = $this->mailbox120Pos($startPos, 9);

        if ($mailbox120Pos !== -1) {
            $nextPos = Pos::fromMailbox120($mailbox120Pos);
            $moves[] = array_merge(
                $moves,
                $this->pawnCapturesMoves(
                    Color::BLACK,
                    $mailbox120Pos,
                    $startPos, $nextPos
                )
            );
        }

        # CAPTURE LOWER RIGHT

        $mailbox120Pos = $this->mailbox120Pos($startPos, 11);

        if ($mailbox120Pos !== -1) {
            $nextPos = Pos::fromMailbox120($mailbox120Pos);
            $moves[] = array_merge(
                $moves,
                $this->pawnCapturesMoves(
                    Color::BLACK,
                    $mailbox120Pos,
                    $startPos,
                    $nextPos
                )
            );
        }

        return $moves;
    }

    /**
     * @param Color $currentColor
     * @param int $mailbox120Pos
     * @param Pos $startPos
     * @param Pos $nextPos
     * @return array<Move>
     */
    private function pawnCapturesMoves(Color $currentColor, int $mailbox120Pos, Pos $startPos, Pos $nextPos): array
    {
        $moves = [];

        if (
            ($this->isOccupiedAt($nextPos) && $this->getPieceAt($nextPos)->color()->is($currentColor->opponent())) ||
            ($this->hasEnPassantCandidate() && $this->enPassant()->isAt($nextPos))
        ) {
            $canPromote = $currentColor->is(Color::WHITE) ? $mailbox120Pos < 8 : $mailbox120Pos > 55;

            // If the pawn has arrived at the last rank, it must be promoted
            if ($canPromote) {
                $moves[] = Move::new($startPos, $nextPos, PieceType::QUEEN);
                $moves[] = Move::new($startPos, $nextPos, PieceType::ROOK);
                $moves[] = Move::new($startPos, $nextPos, PieceType::BISHOP);
                $moves[] = Move::new($startPos, $nextPos, PieceType::KNIGHT);
            } else {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        return $moves;
    }
}