<?php

declare(strict_types=1);

use App\Engine\Engine;
use App\Game\Board;
use App\Game\Element\Meta\Color;
use App\Game\Element\Piece\Pawn;
use App\Game\Element\Piece\Queen;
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

        $last = $engine
            ->board()
            ->history()
            ->last();

        $this->assertNull($last->capturedPiece());
    }

    public function testPawnCaptures()
    {
        $fen = 'rnbqkbnr/ppp1pppp/8/3p4/4P3/8/PPPP1PPP/RNBQKBNR w KQkq - 0 2';
        $move = 'e4d5';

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

        $taken = $engine
            ->board()
            ->history()
            ->last()
            ->capturedPiece();

        $this->assertNotNull($taken);
        $this->assertSame(Color::BLACK->name, $taken->color()->name);
        $this->assertTrue($taken instanceof Pawn);
    }

    public function testPawnCapturesEnPassant()
    {
        $fen = 'rnbqkbnr/ppp2ppp/8/3Pp3/8/8/PPPP1PPP/RNBQKBNR w KQkq e6 0 3';
        $move = 'd5e6';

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

        $taken = $engine
            ->board()
            ->history()
            ->last()
            ->capturedPiece();

        $this->assertNotNull($taken);
        $this->assertSame(Color::BLACK->name, $taken->color()->name);
        $this->assertTrue($taken instanceof Pawn);
    }

    public function testPawnPromotion()
    {
        $fen = 'r1bqkbnr/pPpppppp/8/8/8/8/P1PPPPPP/RNBQKBNR w KQkq - 0 2';
        $move = 'b7b8Q';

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

        $promotion = $engine
            ->board()
            ->history()
            ->last()
            ->promotion();

        $this->assertNotNull($promotion);
        $this->assertTrue($promotion instanceof Queen);
    }
}