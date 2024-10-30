<?php

declare(strict_types=1);

namespace App\Game;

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
use App\Game\Rules\Castle;
use Exception;

final class Board
{
    /** @var array<Piece|null> $squareCases */
    private array $squareCases = [];
    private Color $currentTrait = Color::WHITE;
    private ?Pos $enPassant = null;
    private int $ply = 0;

    private function __construct()
    {
    }

    public function __clone()
    {
        foreach ($this->squareCases as $index => $piece) {
            if ($piece !== null) {
                $this->squareCases[$index] = clone $piece;
            }
        }
    }

    /**
     * Initialize the board with the standard chess starting position or the given positions
     *
     * @param array<Piece|null>|null $positions
     */
    public function init(?array $positions = null): void
    {
        $this->squareCases = is_null($positions) ? [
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
        ] : $positions;

        $this->currentTrait = Color::WHITE;
        $this->enPassant = null;
        $this->ply = 0;
    }

    public static function new(): self
    {
        return new self();
    }

    /**
     * Change the current side to play
     *
     * @return void
     */
    public function changeTrait(): void
    {
        $this->currentTrait = $this->currentTrait->opponent();
        $this->ply++;
    }

    /**
     * Apply the given move to the board
     *
     * @param Move $move
     * @param bool $promote Promote the pawn if the move is a promotion
     * @return bool Return true if the move is legal, false otherwise (the king is in check)
     * @throws Exception
     */
    public function applyMove(Move $move, bool $promote = false): bool
    {
        $startPos = $move->from();
        $nextPos = $move->to();

        $playingPiece = $this->getPieceAt($startPos);
        //$takenPiece = $this->getPieceAt($nextPos);

        $playingPiece = $this->setPieceAt($nextPos, $playingPiece);
        $this->setPieceAt($startPos, null);

        # PAWN EN PASSANT RULES

        if ($playingPiece instanceof Pawn) {
            $currentColor = $playingPiece->color();
            $direction = $currentColor->is(Color::WHITE) ? -8 : 8;

            // Remove the opponent pawn if the move is an en passant
            if ($this->hasEnPassantCandidate() && $this->enPassant()->isAt($nextPos)) {
                $opponentPawnPos = $nextPos->add(-$direction);
                //$takenPiece = $this->getPieceAt($opponentPawnPos);
                $this->setPieceAt($opponentPawnPos, null);
            }

            // Set the en passant candidate if the pawn moves two steps forward from the starting position
            if ($startPos->isPawnStartingPos($currentColor) && $nextPos->isAt($startPos->add(2 * $direction))) {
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
                $nextPos->isCastlingTargetPos(Color::WHITE, Castle::QUEEN_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::A1);
                $this->setPieceAt(Pos::D1, $rook);
                $this->setPieceAt(Pos::A1, null);
            }

            if (
                $playingPiece->color()->is(Color::WHITE) &&
                $nextPos->isCastlingTargetPos(Color::WHITE, Castle::KING_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::H1);
                $this->setPieceAt(Pos::F1, $rook);
                $this->setPieceAt(Pos::H1, null);
            }

            if (
                $playingPiece->color()->is(Color::BLACK) &&
                $nextPos->isCastlingTargetPos(Color::BLACK, Castle::QUEEN_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::A8);
                $this->setPieceAt(Pos::D8, $rook);
                $this->setPieceAt(Pos::A8, null);
            }

            if (
                $playingPiece->color()->is(Color::BLACK) &&
                $nextPos->isCastlingTargetPos(Color::BLACK, Castle::KING_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::H8);
                $this->setPieceAt(Pos::F8, $rook);
                $this->setPieceAt(Pos::H8, null);
            }
        }

        # PAWN PROMOTION RULES

        if ($move->isPromotion() && $playingPiece instanceof Pawn && $promote) {
            $this->setPieceAt($nextPos, $playingPiece->promoteTo($move->promotionType()));
        }

        # CHECK IF THE KING IS IN CHECK

        if ($this->kingIsInCheck($playingPiece->color())) {
            return false;
        }

        return true;
    }

    /**
     * Set the piece at the given position
     *
     * @param Pos $pos
     * @param Piece|null $piece
     * @return Piece|null
     */
    private function setPieceAt(Pos $pos, ?Piece $piece): ?Piece
    {
        $piece?->moveTo($pos);
        $this->squareCases[$pos->value] = $piece;

        return $piece;
    }

    /**
     * Set the en passant candidate position
     *
     * @param Pos|null $pos The position or null to remove the candidate
     */
    private function setEnPassantCandidate(?Pos $pos): void
    {
        $this->enPassant = $pos;
    }

    /**
     * Check if the king of the given color is in check
     *
     * @param Color $color
     * @return bool
     * @throws Exception
     */
    public function kingIsInCheck(Color $color): bool
    {
        $king = array_filter(
            $this->squareCases(),
            fn(Piece|null $piece) => $piece instanceof King && $piece->color()->is($color)
        );

        if (count($king) === 0) {
            throw new Exception($color->name . " king not found");
        }

        $kingPos = array_values($king)[0]->position();

        return $this->isAttackedAt($kingPos, $color->opponent());
    }

    /**
     * Check if the position is attacked by the given opponent color
     *
     * @param Pos $pos
     * @param Color $opponent
     *
     * @return bool
     */
    private function isAttackedAt(Pos $pos, Color $opponent): bool
    {
        $movesList = $this->movesListOf($opponent, false);

        foreach ($movesList as $move) {
            if ($move->to()->isAt($pos)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Return the list of moves for the given color
     *
     * @param Color|null $color
     * @param bool $checkCastling Check if the king can castle (false for recursive calls when checking if the king is in check)
     *
     * @return array<Move>
     */
    public function movesListOf(?Color $color, bool $checkCastling = true): array
    {
        $color = $color === null ? $this->currentTrait() : $color;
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
     * Return the current color to play
     *
     * @return Color
     */
    public function currentTrait(): Color
    {
        return $this->currentTrait;
    }

    /**
     * Return the array of pieces on the board
     *
     * @return array<Piece|null>
     */
    public function squareCases(): array
    {
        return $this->squareCases;
    }

    /**
     * Return the list of moves for a given pawn piece
     *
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

        // CAPTURE MOVES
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

    /**
     * Check if the position is occupied at the given position
     *
     * @param Pos $pos
     * @return bool
     */
    private function isOccupiedAt(Pos $pos): bool
    {
        return $this->getPieceAt($pos) !== null;
    }

    /**
     * Return the piece at the given position
     *
     * @param Pos $pos
     * @return Piece|null
     */
    private function getPieceAt(Pos $pos): ?Piece
    {
        return $this->squareCases[$pos->value];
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

    /**
     * Check if the board has an en passant candidate
     *
     * @return bool
     */
    private function hasEnPassantCandidate(): bool
    {
        return $this->enPassant() !== null;
    }

    /**
     * Return the en passant candidate position
     *
     * @return Pos|null Return the position or null if there is no candidate
     */
    private function enPassant(): ?Pos
    {
        return $this->enPassant;
    }

    /**
     * Return the list of moves for a given rook or a given queen piece (same moves)
     *
     * @param Queen|Rook $piece
     * @return array<Move>
     */
    private function rookMoves(Queen|Rook $piece): array
    {
        return $this->rectilinearMoves(Coordinates::ROOK_MOVES, $piece);
    }

    /**
     * Return the list of moves for a given piece that can move in a rectilinear way (rook, bishop, queen)
     *
     * @param int[] $movesCoords The list of board coordinates to check
     * @param Piece $piece The piece to move
     * @return array<Move>
     */
    private function rectilinearMoves(array $movesCoords, Piece $piece): array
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
     * @param Knight $knight
     * @return array<Move>
     */
    private function knightMoves(Knight $knight): array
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

            if (!$this->isOccupiedAt($nextPos) || $this->getPieceAt($nextPos)->color()->is($opponentColor)) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        return $moves;
    }

    /**
     * Return the list of moves for a given bishop or a given queen piece (same moves)
     *
     * @param Bishop|Queen $piece
     * @return array<Move>
     */
    private function bishopMoves(Bishop|Queen $piece): array
    {
        return $this->rectilinearMoves(Coordinates::BISHOP_MOVES, $piece);
    }

    /**
     * Return the list of moves for a given queen piece
     * NOTE: The queen moves are the combination of the rook and bishop moves
     *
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
     * Return the list of moves for a given king piece
     *
     * @param King $king
     * @param bool $checkCastling Check if the king can castle (false for recursive calls when checking if the king is in check)
     *
     * @return array<Move>
     */
    private function kingMoves(King $king, bool $checkCastling): array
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

            if (!$this->isOccupiedAt($nextPos) || $this->getPieceAt($nextPos)->color()->is($opponentColor)) {
                $moves[] = Move::new($startPos, $nextPos);
            }
        }

        if ($king->hasAlreadyMoved() || !$checkCastling) {
            return $moves;
        }

        // Castling

        if ($this->kingCanCastle($color, $startPos, Castle::KING_SIDE)) {
            $moves[] = Move::new($startPos, $color->is(Color::WHITE) ? Pos::G1 : Pos::G8);
        }


        if ($this->kingCanCastle($color, $startPos, Castle::QUEEN_SIDE)) {
            $moves[] = Move::new($startPos, $color->is(Color::WHITE) ? Pos::C1 : Pos::C8);
        }

        return $moves;
    }

    /**
     * Check if the king of a given color can castle on the given side
     *
     * @param Color $color
     * @param Pos $pos
     * @param Castle $side
     * @return bool
     */
    public function kingCanCastle(
        Color $color,
        Pos $pos,
        Castle $side
    ): bool
    {
        $opponent = $color->opponent();

        if ($side->is(Castle::KING_SIDE)) {
            $kingSideRookPos = $color->is(Color::WHITE) ? Pos::H1 : Pos::H8;
            $kingSideRook = $this->getPieceAt($kingSideRookPos);

            if (
                $kingSideRook instanceof Rook &&
                !$kingSideRook->hasAlreadyMoved()
            ) {

                $kingSideCaseF = $color->is(Color::WHITE) ? Pos::F1 : Pos::F8;
                $kingSideCaseG = $color->is(Color::WHITE) ? Pos::G1 : Pos::G8;

                return !$this->isOccupiedAt($kingSideCaseF) &&
                    !$this->isAttackedAt($kingSideCaseF, $opponent) &&
                    !$this->isOccupiedAt($kingSideCaseG) &&
                    !$this->isAttackedAt($kingSideCaseG, $opponent) &&
                    !$this->isAttackedAt($pos, $opponent);
            }

            return false;
        }

        $queenSideRookPos = $color->is(Color::WHITE) ? Pos::A1 : Pos::A8;
        $queenSideRook = $this->getPieceAt($queenSideRookPos);

        if ($queenSideRook instanceof Rook && !$queenSideRook->hasAlreadyMoved()) {
            $queenSideCaseB = $color->is(Color::WHITE) ? Pos::B1 : Pos::B8;
            $queenSideCaseC = $color->is(Color::WHITE) ? Pos::C1 : Pos::C8;
            $queenSideCaseD = $color->is(Color::WHITE) ? Pos::D1 : Pos::D8;

            return !$this->isOccupiedAt($queenSideCaseB) &&
                !$this->isOccupiedAt($queenSideCaseC) &&
                !$this->isAttackedAt($queenSideCaseC, $opponent) &&
                !$this->isOccupiedAt($queenSideCaseD) &&
                !$this->isAttackedAt($queenSideCaseD, $opponent) &&
                !$this->isAttackedAt($pos, $opponent);
        }

        return false;
    }

    /**
     * Undo the last move
     *
     * @param Board $copy The board state to restore
     * @return void
     */
    public function undoMove(Board $copy): void
    {
        $this->squareCases = [];
        foreach ($copy->squareCases as $index => $piece) {
            if ($piece !== null) {
                $this->squareCases[$index] = clone $piece;
            } else {
                $this->squareCases[$index] = null;
            }
        }

        $this->currentTrait = $copy->currentTrait;
        $this->enPassant = $copy->enPassant;
        $this->ply = $copy->ply;
    }
}