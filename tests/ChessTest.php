<?php

declare(strict_types=1);

use App\Engine\Engine;
use App\Game\Board;
use App\Game\Rules\GameStatus;
use App\Notation\FenExtractor;
use PHPUnit\Framework\TestCase;

class ChessTest extends TestCase
{
    public function testPawnMove()
    {
        $fen = 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1';
        $move = 'e2e4';

        $valid = FenExtractor::validate($fen);
        $this->assertTrue($valid);

        $properties = FenExtractor::properties($fen);
        $engine = Engine::of(
            Board::of(
                $properties['pieces'],
                $properties['trait'],
                $properties['enPassant'],
                $properties['halfmove'],
                $properties['fullmove']
            )
        );

        $res = $engine->userMove($move);
        $this->assertSame(GameStatus::CONTINUE, $res);
    }
}