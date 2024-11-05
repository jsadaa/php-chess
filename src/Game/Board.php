<?php

declare(strict_types=1);

namespace App\Game;

use App\Engine\History\Record;
use App\Game\Element\Meta\Color;
use App\Game\Element\Meta\Pos;
use App\Game\Element\Piece\King;
use App\Game\Element\Piece\Pawn;
use App\Game\Element\Piece\Piece;
use App\Game\Rules\Castle;

final class Board
{
    /** @var array<Piece|null> $squareCases */
    private array $squareCases;
    private Color $currentTrait;
    private ?Pos $enPassant;
    private int $halfmoveClock;
    private int $fullmoveNumber;

    private function __construct(array $pieces, Color $activeColor, ?Pos $enPassantTarget, int $halfmoveClock, int $fullmoveNumber)
    {
        $this->squareCases = $pieces;
        $this->currentTrait = $activeColor;
        $this->enPassant = $enPassantTarget;
        $this->halfmoveClock = $halfmoveClock;
        $this->fullmoveNumber = $fullmoveNumber;

        return $this;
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
     * Change the current side to play
     *
     * @return void
     */
    public function changeTrait(): void
    {
        $this->currentTrait = $this->currentTrait->opponent();
        $this->halfmoveClock++;

        if ($this->halfmoveClock % 2 === 0) {
            $this->fullmoveNumber++;
        }
    }

    /**
     * Apply the given move to the board
     *
     * @param Move $move
     * @param bool $promote Promote the pawn if the move is a promotion
     * @return Record The record of the move
     */
    public function applyMove(Move $move, bool $promote = false): Record
    {
        $startPos = $move->from();
        $nextPos = $move->to();

        $playingPiece = $this->getPieceAt($startPos);
        $takenPiece = $this->getPieceAt($nextPos);

        $playingPiece = $this->setPieceAt($nextPos, $playingPiece);
        $this->setPieceAt($startPos, null);

        if ($takenPiece !== null) {
            $this->halfmoveClock = 0;
        }

        # PAWN EN PASSANT RULES

        if ($playingPiece instanceof Pawn) {
            $this->halfmoveClock = 0;
            $currentColor = $playingPiece->color();
            $direction = $currentColor->match(Color::WHITE) ? -8 : 8;

            // Remove the opponent pawn if the move is an en passant
            if ($this->hasEnPassantCandidate() && $this->enPassant()->match($nextPos)) {
                $opponentPawnPos = $nextPos->add(-$direction);
                $takenPiece = $this->getPieceAt($opponentPawnPos);
                $this->setPieceAt($opponentPawnPos, null);
            }

            // Set the en passant candidate if the pawn moves two steps forward from the starting position
            if ($startPos->isPawnStartingPos($currentColor) && $nextPos->match($startPos->add(2 * $direction))) {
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
                $playingPiece->color()->match(Color::WHITE) &&
                $nextPos->isCastlingTargetPos(Color::WHITE, Castle::QUEEN_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::A1);
                $this->setPieceAt(Pos::D1, $rook);
                $this->setPieceAt(Pos::A1, null);
            }

            if (
                $playingPiece->color()->match(Color::WHITE) &&
                $nextPos->isCastlingTargetPos(Color::WHITE, Castle::KING_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::H1);
                $this->setPieceAt(Pos::F1, $rook);
                $this->setPieceAt(Pos::H1, null);
            }

            if (
                $playingPiece->color()->match(Color::BLACK) &&
                $nextPos->isCastlingTargetPos(Color::BLACK, Castle::QUEEN_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::A8);
                $this->setPieceAt(Pos::D8, $rook);
                $this->setPieceAt(Pos::A8, null);
            }

            if (
                $playingPiece->color()->match(Color::BLACK) &&
                $nextPos->isCastlingTargetPos(Color::BLACK, Castle::KING_SIDE)
            ) {
                $rook = $this->getPieceAt(Pos::H8);
                $this->setPieceAt(Pos::F8, $rook);
                $this->setPieceAt(Pos::H8, null);
            }
        }

        # PAWN PROMOTION RULES
        $promotionPiece = null;

        if ($move->isPromotion() && $playingPiece instanceof Pawn && $promote) {
            $this->setPieceAt($nextPos, $playingPiece->promoteTo($move->promotionType()));
            $promotionPiece = $this->getPieceAt($nextPos);
        }

        return Record::of(
            $startPos,
            $nextPos,
            $playingPiece,
            $takenPiece,
            $promotionPiece
        );
    }

    /**
     * Return the piece at the given position
     *
     * @param Pos $pos
     * @return Piece|null
     */
    public function getPieceAt(Pos $pos): ?Piece
    {
        return $this->squareCases[$pos->value];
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
     * Check if the board has an en passant candidate
     *
     * @return bool
     */
    public function hasEnPassantCandidate(): bool
    {
        return $this->enPassant() !== null;
    }

    /**
     * Return the en passant candidate position
     *
     * @return Pos|null Return the position or null if there is no candidate
     */
    public function enPassant(): ?Pos
    {
        return $this->enPassant;
    }

    /**
     * Set the en passant candidate position
     *
     * @param Pos|null $pos The position or null to remove the candidate
     */
    public function setEnPassantCandidate(?Pos $pos): void
    {
        $this->enPassant = $pos;
    }

    public static function of(
        array $pieces,
        Color $activeColor,
        ?Pos  $enPassantTarget,
        int   $halfmoveClock,
        int   $fullmoveNumber
    ): Board
    {
        return new self($pieces, $activeColor, $enPassantTarget, $halfmoveClock, $fullmoveNumber);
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
     * Return the current color to play
     *
     * @return Color
     */
    public function currentTrait(): Color
    {
        return $this->currentTrait;
    }

    /**
     * Check if the position is occupied at the given position
     *
     * @param Pos $pos
     * @return bool
     */
    public function isOccupiedAt(Pos $pos): bool
    {
        return $this->getPieceAt($pos) !== null;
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
        $this->halfmoveClock = $copy->halfmoveClock;
        $this->fullmoveNumber = $copy->fullmoveNumber;
    }

    /**
     * Check if the position is attacked by the given opponent color
     *
     * @param Pos $pos
     * @param array<Move> $movesList
     * @return bool
     */
    public function isAttackedAt(Pos $pos, array $movesList): bool
    {
        foreach ($movesList as $move) {
            if ($move->to()->match($pos)) {
                return true;
            }
        }

        return false;
    }
}