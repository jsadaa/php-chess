<?php

declare(strict_types=1);

use App\Engine\Engine;
use App\Game\Board;
use App\Game\Element\Meta\Color;
use App\Game\Element\Piece\Bishop;
use App\Game\Element\Piece\Knight;
use App\Game\Element\Piece\Pawn;
use App\Game\Element\Piece\Queen;
use App\Game\Rules\GameStatus;
use App\Notation\FenExtractor;
use PHPUnit\Framework\TestCase;

class BasicRulesTest extends TestCase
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

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertNull($taken);
        $this->assertTrue($playing instanceof Pawn);
        $this->assertTrue($playing->color()->is(Color::WHITE));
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

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertTrue($playing instanceof Pawn);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($taken instanceof Pawn);
        $this->assertTrue($taken->color()->is(Color::BLACK));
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

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertTrue($playing instanceof Pawn);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($taken instanceof Pawn);
        $this->assertTrue($taken->color()->is(Color::BLACK));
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

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $promotion = $last->promotion();

        $this->assertTrue($playing instanceof Pawn);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($promotion instanceof Queen);
        $this->assertTrue($promotion->color()->is(Color::WHITE));
    }

    public function testKnightMove()
    {
        $fen = 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1';
        $move = 'g1f3';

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

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertNull($taken);
        $this->assertTrue($playing instanceof Knight);
        $this->assertTrue($playing->color()->is(Color::WHITE));
    }

    public function testKnightCaptures()
    {
        $fen = 'rnbqkbnr/ppp2ppp/4p3/3p4/3P4/2N5/PPP1PPPP/R1BQKBNR w KQkq - 0 1';
        $move = 'c3d5';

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

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertTrue($playing instanceof Knight);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($taken instanceof Pawn);
        $this->assertTrue($taken->color()->is(Color::BLACK));
    }

    public function testBishopMove()
    {
        $fen = 'rnbqkbnr/pppp1ppp/4p3/8/8/4P3/PPPP1PPP/RNBQKBNR w KQkq - 0 1';
        $move = 'f1c4';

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

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertNull($taken);
        $this->assertTrue($playing instanceof Bishop);
        $this->assertTrue($playing->color()->is(Color::WHITE));
    }

    public function testBishopCaptures()
    {
        $fen = 'rnbqkbnr/ppp2ppp/8/3pp3/2B1P3/8/PPPP1PPP/RNBQK1NR w KQkq - 0 1';
        $move = 'c4d5';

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
            ->last();

        $playing = $taken->playingPiece();
        $taken = $taken->capturedPiece();

        $this->assertTrue($playing instanceof Bishop);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($taken instanceof Pawn);
        $this->assertTrue($taken->color()->is(Color::BLACK));
    }
}