<?php

namespace App\Engine;

use App\Exception\IllegalMove;
use App\Game\Board;
use App\Game\Element\Meta\PieceType;
use App\Game\Element\Meta\Pos;
use App\Game\Move;

final readonly class Engine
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

    /**
     * @throws \Exception
     */
    public function userMove(string $arg): Board
    {
        // TODO check endgame

        $cmdMove = $this->extractCommand($arg);
        $promotion = $this->extractPromotion($arg);
        $cmdMove->setPromotion($promotion);

        $possibleMoves = $this->board()->movesListOf($this->board()->currentColor());
        $search = array_filter(
            $possibleMoves,
            fn(Move $move) => $move->match($cmdMove)
        );

        if (empty($search)) {
            throw new IllegalMove('Illegal move : ' . $arg);
       }

        $promote = false;

        if ($cmdMove->isPromotion()) {
            $promote = true;
        }

        $legal = $this->board()->applyMove($cmdMove, $promote);

        if (!$legal) {
            throw new IllegalMove(
                'Illegal move : ' . $this->board()->currentColor()->name . ' king is in check'
            );
        }

        return $this->board();
    }

    private function extractCommand(string $arg): Move
    {
        if (strlen($arg) !== 4 && strlen($arg) !== 5) {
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

    private function extractPromotion(string $arg): ?PieceType
    {
        if (strlen($arg) !== 5) {
            return null;
        }

        return PieceType::fromString($arg[4]);
    }
}