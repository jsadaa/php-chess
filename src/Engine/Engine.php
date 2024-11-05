<?php

declare(strict_types=1);

namespace App\Engine;

use App\Engine\History\History;
use App\Exception\IllegalMove;
use App\Game\Board;
use App\Game\Element\Meta\Color;
use App\Game\Element\Meta\PieceType;
use App\Game\Element\Meta\Pos;
use App\Game\Move;
use App\Game\Rules\GameStatus;
use App\Game\Rules\Rules;
use Exception;
use InvalidArgumentException;

final readonly class Engine
{
    private function __construct(
        private Board   $board,
        private Rules   $rules,
        private History $history,
    )
    {
    }

    public static function of(Board $board): Engine
    {
        return new self($board, Rules::new(), History::new());
    }

    /**
     * Apply the user move and return the game status
     *
     * @param string $arg The move in UCI format
     * @return GameStatus The game status after the move
     * @throws IllegalMove If the move is illegal
     * @throws Exception
     */
    public function makeMove(string $arg): GameStatus
    {
        $boardCopy = clone $this->board();

        $userMove = $this->extractMove($arg);
        $promotion = $this->extractPromotion($arg);
        $userMove->setPromotion($promotion);

        $possibleMoves = $this->rules()->movesListOf($this->board(), $this->board()->currentTrait());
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

        $record = $this->board()->applyMove($userMove, $promote);

        if ($this->rules()->kingIsInCheck($this->board(), $this->board()->currentTrait())) {
            $this->board()->undoMove($boardCopy);
            throw new IllegalMove(
                'Illegal move : ' . $this->board()->currentTrait()->name . ' king is in check'
            );
        }

        $this->board()->changeTrait();
        $this->history()->add($record);

        return $this->evalGameState();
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
     * Extract the move from the user input
     *
     * @param string $arg
     * @return Move
     * @throws InvalidArgumentException If the move is invalid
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
        ) {
            throw new InvalidArgumentException('Invalid command');
        }

        if (
            !ctype_digit($arg[1]) ||
            !ctype_digit($arg[3]) ||
            (int)$arg[1] < 1 ||
            (int)$arg[1] > 8 ||
            (int)$arg[3] < 1 ||
            (int)$arg[3] > 8
        ) {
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

    public function rules(): Rules
    {
        return $this->rules;
    }

    public function history(): History
    {
        return $this->history;
    }

    /**
     * Evaluate the game state
     *
     * @return GameStatus WHITE_MATES, BLACK_MATES, STALEMATE or CONTINUE
     * @throws Exception
     */
    private function evalGameState(): GameStatus
    {
        $boardCopy = clone $this->board();
        $canStillMove = false;

        $movesList = $this->rules()->movesListOf($this->board(), $this->board()->currentTrait());

        foreach ($movesList as $move) {
            $this->board()->applyMove($move);
            if (!$this->rules()->kingIsInCheck($this->board(), $this->board()->currentTrait())) {
                $canStillMove = true;
                $this->board()->undoMove($boardCopy);
                break;
            } else {
                $this->board()->undoMove($boardCopy);
            }
        }

        if (!$canStillMove) {
            $res = match (true) {
                $this->rules()->kingIsInCheck($this->board(), $this->board()->currentTrait()) =>
                $this->board()->currentTrait()->match(Color::WHITE) ?
                    GameStatus::BLACK_MATES : GameStatus::WHITE_MATES,
                default => GameStatus::STALEMATE,
            };
        } else {
            $res = GameStatus::CONTINUE;
        }

        return $res;
    }
}