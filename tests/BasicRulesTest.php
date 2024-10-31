<?php

declare(strict_types=1);

use App\Engine\Engine;
use App\Exception\IllegalMove;
use App\Game\Board;
use App\Game\Element\Meta\Color;
use App\Game\Element\Meta\Pos;
use App\Game\Element\Piece\Bishop;
use App\Game\Element\Piece\King;
use App\Game\Element\Piece\Knight;
use App\Game\Element\Piece\Pawn;
use App\Game\Element\Piece\Queen;
use App\Game\Element\Piece\Rook;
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

        $res = $engine->makeMove($move);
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
        $this->assertTrue($playing->position()->isAt(Pos::E4));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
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

        $res = $engine->makeMove($move);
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
        $this->assertTrue($playing->position()->isAt(Pos::D5));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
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

        $res = $engine->makeMove($move);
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
        $this->assertTrue($playing->position()->isAt(Pos::E6));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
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

        $res = $engine->makeMove($move);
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
        $this->assertTrue($promotion->position()->isAt(Pos::B8));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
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

        $res = $engine->makeMove($move);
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
        $this->assertTrue($playing->position()->isAt(Pos::F3));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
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

        $res = $engine->makeMove($move);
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
        $this->assertTrue($playing->position()->isAt(Pos::D5));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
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

        $res = $engine->makeMove($move);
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
        $this->assertTrue($playing->position()->isAt(Pos::C4));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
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

        $res = $engine->makeMove($move);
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
        $this->assertTrue($playing->position()->isAt(Pos::D5));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
    }

    public function testRookMove()
    {
        $fen = 'r2qkbnr/ppp1pppp/2npb3/8/8/2NPB3/PPP1PPPP/R2QKBNR w KQkq - 0 1';
        $move = 'a1c1';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::CONTINUE, $res);

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertNull($taken);
        $this->assertTrue($playing instanceof Rook);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($playing->position()->isAt(Pos::C1));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
    }

    public function testRookCaptures()
    {
        $fen = '1rbqkbnr/p1p1pppp/2np4/1P6/8/2NP4/1PP1PPPP/R1BQKBNR w KQkq - 0 1';
        $move = 'a1a7';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::CONTINUE, $res);

        $taken = $engine
            ->board()
            ->history()
            ->last();

        $playing = $taken->playingPiece();
        $taken = $taken->capturedPiece();

        $this->assertTrue($playing instanceof Rook);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($taken instanceof Pawn);
        $this->assertTrue($taken->color()->is(Color::BLACK));
        $this->assertTrue($playing->position()->isAt(Pos::A7));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
    }

    public function testQueenMove()
    {
        $fen = 'rnbqkbnr/pppp1ppp/8/4p3/4P3/8/PPPP1PPP/RNBQKBNR w KQkq - 0 1';
        $move = 'd1g4';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::CONTINUE, $res);

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertNull($taken);
        $this->assertTrue($playing instanceof Queen);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($playing->position()->isAt(Pos::G4));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
    }

    public function testQueenCaptures()
    {
        $fen = 'rn1qkbnr/ppp2ppp/3p4/4p3/4P1b1/3P4/PPP2PPP/RNBQKBNR w KQkq - 0 1';
        $move = 'd1g4';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::CONTINUE, $res);

        $taken = $engine
            ->board()
            ->history()
            ->last();

        $playing = $taken->playingPiece();
        $taken = $taken->capturedPiece();

        $this->assertTrue($playing instanceof Queen);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($taken instanceof Bishop);
        $this->assertTrue($taken->color()->is(Color::BLACK));
        $this->assertTrue($playing->position()->isAt(Pos::G4));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
    }

    public function testKingMove()
    {
        $fen = 'rnbqkbnr/pppp1ppp/8/4p3/4P3/8/PPPP1PPP/RNBQK2R w KQkq - 0 1';
        $move = 'e1e2';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::CONTINUE, $res);

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertNull($taken);
        $this->assertTrue($playing instanceof King);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($playing->position()->isAt(Pos::E2));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
    }

    public function testKingCaptures()
    {
        $fen = 'rnbqk1nr/pppp1ppp/8/4p3/4P3/4bP2/PPPPK1PP/RNBQ1BNR w KQkq - 0 1';
        $move = 'e2e3';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::CONTINUE, $res);

        $taken = $engine
            ->board()
            ->history()
            ->last();

        $playing = $taken->playingPiece();
        $taken = $taken->capturedPiece();

        $this->assertTrue($playing instanceof King);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($taken instanceof Bishop);
        $this->assertTrue($taken->color()->is(Color::BLACK));
        $this->assertTrue($playing->position()->isAt(Pos::E3));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
    }

    public function testKingCastlingKingSide()
    {
        $fen = 'rnbqk2r/pppp1ppp/5n2/2b1p3/2B1P3/5N2/PPPP1PPP/RNBQK2R w KQkq - 4 4';
        $move = 'e1g1';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::CONTINUE, $res);

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();
        $rook = $engine->board()->getPieceAt(Pos::F1);

        $this->assertNull($taken);
        $this->assertTrue($playing instanceof King);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($playing->position()->isAt(Pos::G1));
        $this->assertTrue($rook instanceof Rook);
        $this->assertTrue($rook->color()->is(Color::WHITE));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::BLACK));
    }

    public function testKingCastlingQueenSide()
    {
        $fen = 'r3kbnr/pppqpppp/2n5/3p4/3P4/2N5/PPPQPPPP/R3KBNR b KQkq - 4 4';
        $move = 'e8c8';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::CONTINUE, $res);

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();
        $rook = $engine->board()->getPieceAt(Pos::D8);

        $this->assertNull($taken);
        $this->assertTrue($playing instanceof King);
        $this->assertTrue($playing->color()->is(Color::BLACK));
        $this->assertTrue($playing->position()->isAt(Pos::C8));
        $this->assertTrue($rook instanceof Rook);
        $this->assertTrue($rook->color()->is(Color::BLACK));
        $this->assertTrue($engine->board()->currentTrait()->is(Color::WHITE));
    }

    public function testCheck()
    {
        $fen = 'rnbqkbnr/ppp2ppp/3p4/4p3/4P3/5N2/PPPP1PPP/RNBQKB1R w KQkq - 0 3';
        $move = 'f1b5';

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

        $res = $engine->makeMove($move);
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
        $this->assertTrue($playing->position()->isAt(Pos::B5));
        $this->assertTrue($engine->board()->kingIsInCheck(Color::BLACK));

        $this->expectException(IllegalMove::class);

        $engine->makeMove('a7a6');
    }

    public function testCheckMate()
    {
        $fen = 'r1bqkb1r/pppp1ppp/2n2n2/4p2Q/2B1P3/8/PPPP1PPP/RNB1K1NR w KQkq - 4 4';
        $move = 'h5f7';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::WHITE_MATES, $res);

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertTrue($taken instanceof Pawn);
        $this->assertTrue($playing instanceof Queen);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($playing->position()->isAt(Pos::F7));
        $this->assertTrue($engine->board()->kingIsInCheck(Color::BLACK));
    }

    public function testStaleMate()
    {
        error_reporting(E_ALL);
        $fen = '5k2/8/5K2/8/8/7Q/B7/8 w - - 0 1';
        $move = 'h3h5';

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

        $res = $engine->makeMove($move);
        $this->assertSame(GameStatus::STALEMATE, $res);

        $last = $engine
            ->board()
            ->history()
            ->last();

        $playing = $last->playingPiece();
        $taken = $last->capturedPiece();

        $this->assertNull($taken);
        $this->assertTrue($playing instanceof Queen);
        $this->assertTrue($playing->color()->is(Color::WHITE));
        $this->assertTrue($playing->position()->isAt(Pos::H5));
    }
}