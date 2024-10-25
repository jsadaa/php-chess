<?php

namespace App\Engine;

use App\Game\Element\Board;
use App\Game\Element\Meta\Pos;
use App\Game\Rules\Move;

final class Engine
{
    private function __construct(private Board $board)
    {
    }

    public static function of(Board $board): Engine
    {
        return new self($board);
    }

    public function start(): void
    {
        $this->board->init();
    }

    public function board(): Board
    {
        return $this->board;
    }

    public function userMove(string $arg): Board
    {
        // TODO check endgame

        try {
            $cmdMove = $this->extractCommand($arg);
        } catch (\InvalidArgumentException $e) {
            echo 'Error: ' . $e->getMessage() . PHP_EOL;
            exit(1);
        }

        // TODO Check promotion case

        try {
            $possibleMoves = $this->board->movesListOf($this->board->currentColor());
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage() . PHP_EOL;
            exit(1);
        }

        $search = array_filter(
            $possibleMoves,
            fn(Move $move) => $move->isSameAs($cmdMove)
        );

        if (empty($search)) {
            echo 'Error: Illegal move ' . $arg . PHP_EOL;
            exit(1);
        }

        try {
            $this->board()->applyMove($cmdMove);
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage() . PHP_EOL;
            exit(1);
        }

        return $this->board();
    }

    private function extractCommand(string $arg): Move
    {
        if (strlen($arg) !== 4) {
            throw new \InvalidArgumentException('Invalid command');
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
            throw new \InvalidArgumentException('Invalid command');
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
            throw new \InvalidArgumentException('Invalid command');
        }

        return Move::new(Pos::fromString($arg[0] . $arg[1]), Pos::fromString($arg[2] . $arg[3]));
    }
}