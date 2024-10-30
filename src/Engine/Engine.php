<?php

namespace App\Engine;

use App\Exception\IllegalMove;
use App\Game\Board;
use App\Game\Element\Meta\Color;
use App\Game\Element\Meta\PieceType;
use App\Game\Element\Meta\Pos;
use App\Game\Move;
use App\Game\Rules\GameStatus;
use Exception;
use InvalidArgumentException;

final readonly class Engine
{
    private function __construct(private Board $board)
    {
    }

    public static function of(Board $board): Engine
    {
        return new self($board);
    }

    /**
     * Initialize the board
     */
    public function start(): void
    {
        $this->board->init();
    }

    /**
     * Return the board
     *
     * @return Board
     */
    public function board(): Board
    {
        return $this->board;
    }

    /**
     * Apply the user move and return the game status
     *
     * @param string $arg
     * @throws Exception If the move is illegal
     * @return GameStatus The game status after the move
     */
    public function userMove(string $arg): GameStatus
    {
        $boardCopy = clone $this->board();

        $userMove = $this->extractMove($arg);
        $promotion = $this->extractPromotion($arg);
        $userMove->setPromotion($promotion);

        $possibleMoves = $this->board()->movesListOf($this->board()->currentSide());
        $search = array_filter(
            $possibleMoves,
            fn(Move $move) => $move->match($userMove)
        );

        if (count($search) === 0) {
            throw new IllegalMove('Illegal move : ' . $arg);
        }

        $promote = false;

        if ($userMove->isPromotion()) {
            $promote = true;
        }

        $legal = $this->board()->applyMove($userMove, $promote);

        if (!$legal) {
            $this->board()->undoMove($boardCopy);
            throw new IllegalMove(
                'Illegal move : ' . $this->board()->currentSide()->name . ' king is in check'
            );
        }

        $this->board()->changeTrait();

        // TODO: Add History / Handle rollback with history

        return $this->evalGameState();
    }

    /**
     * Evaluate the game state
     *
     * @throws Exception
     * @return GameStatus WHITE_MATES, BLACK_MATES, STALEMATE or CONTINUE
     */
    private function evalGameState(): GameStatus
    {
        $boardCopy = clone $this->board();
        $canStillMove = false;

        $movesList = $this->board()->movesListOf($this->board()->currentSide());

        foreach ($movesList as $move) {
            $legal = $this->board()->applyMove($move);
            if ($legal) {
                $canStillMove = true;
                $this->board()->undoMove($boardCopy);
                break;
            } else {
                $this->board()->undoMove($boardCopy);
            }
        }

        if (!$canStillMove) {
            $res = match (true) {
                $this->board()->kingIsInCheck($this->board()->currentSide()) =>
                    $this->board()->currentSide()->is(Color::WHITE) ?
                    GameStatus::BLACK_MATES : GameStatus::WHITE_MATES,
                default => GameStatus::STALEMATE,
            };
        } else {
            $res = GameStatus::CONTINUE;
        }

        return $res;
    }

    /**
     * Extract the move from the user input
     *
     * @param string $arg
     * @throws InvalidArgumentException If the move is invalid
     * @return Move
     */
    private function extractMove(string $arg): Move
    {
        if (strlen($arg) !== 4 && strlen($arg) !== 5) {
            throw new InvalidArgumentException('Invalid command');
        }

        if (
            !ctype_alpha($arg[0]) ||
            !ctype_alpha($arg[2]) ||
            ord($arg[0]) < 97 ||
            ord($arg[0]) > 104 ||
            ord($arg[2]) < 97 ||
            ord($arg[2]) > 104
        )
        {
            throw new InvalidArgumentException('Invalid command');
        }

        if (
            !ctype_digit($arg[1]) ||
            !ctype_digit($arg[3]) ||
            (int) $arg[1] < 1 ||
            (int) $arg[1] > 8 ||
            (int) $arg[3] < 1 ||
            (int) $arg[3] > 8
        )
        {
            throw new InvalidArgumentException('Invalid command');
        }

        return Move::new(Pos::fromString($arg[0] . $arg[1]), Pos::fromString($arg[2] . $arg[3]));
    }

    /**
     * Extract the promotion piece type from the user input
     *
     * @param string $arg
     * @return PieceType|null
     */
    private function extractPromotion(string $arg): ?PieceType
    {
        if (strlen($arg) !== 5) {
            return null;
        }

        return PieceType::fromString($arg[4]);
    }
}