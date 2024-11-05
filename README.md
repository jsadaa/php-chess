# PHP Chess Engine

This is a simple chess engine written in PHP. 

It is partially based on the [Python Chess Engine by Tazeg](https://github.com/Tazeg/JePyChess), but with a different architecture.

## Prerequisites

- PHP >= 8.0
- Composer

## Usage

There's two ways to use this engine:

1. As a console application
2. As a library

### Console Application

To use the engine as a console application, you can run the `chess.php` file from the command line and follow the instructions.

```bash
php src/Script/chess.php
```

### Library

The engine is built around the Engine and Board classes. You can use the Engine class to make moves and get the current board state.

```php
require_once 'vendor/autoload.php';

$fen = 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1'; // or pass Fen::STANDARD->value for the standard starting position
if (!FenExtractor::validate($fen)) {
    throw new \InvalidArgumentException('Invalid FEN');
}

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

$engine->makeMove('e2e4');
```

and build on top of that.

The `makeMove` method accepts a move in the uci format (e.g. `e2e4`|`e7e8q` for promotion) and return a GameStatus enum case :

```php
enum GameStatus
{
    case WHITE_MATES;
    case BLACK_MATES;
    case STALEMATE;
    case CONTINUE;
}
```

If the move is illegal, the method will throw an `IllegalMove`.

```php
try {
    $engine->makeMove('e2e5');
} catch (IllegalMove $e) {
    echo 'Illegal move';
}
```

## Tests

To run the tests, you can use the following command:

```bash
make test
```

For now, the tests are only checking basic moves, castling, en passant, promotion and end game conditions (checkmate and stalemate).

