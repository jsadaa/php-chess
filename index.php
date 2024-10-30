<?php

declare(strict_types=1);

require './vendor/autoload.php';

use App\Engine\Engine;
use App\Exception\IllegalMove;
use App\Game\Board;
use App\Game\Element\Meta\Color;
use App\Game\Rules\GameStatus;
use App\Notation\Fen;
use App\Notation\FenExtractor;
use App\Service\Display;

Display::clearScreen();

### Menu

echo 'PHP Chess' . PHP_EOL;
echo '1. Play' . PHP_EOL;
echo '2. Load from FEN' . PHP_EOL;
echo '3. Exit' . PHP_EOL;

while (true) {
    $input = readline('Choose an option (1|2|3): ');

    try {
        switch ($input) {
            case '1':
                $properties = FenExtractor::properties(Fen::STANDARD->value);
                $engine = Engine::of(
                    Board::of(
                        $properties['pieces'],
                        Color::WHITE,
                        null,
                        0,
                        fullmoveNumber: 1
                    )
                );
                break 2;
            case '2':
                $fen = readline('Enter FEN: ');
                if (!FenExtractor::validate($fen)) {
                    throw new InvalidArgumentException('Invalid FEN provided');
                }

                $properties = FenExtractor::properties(Fen::STANDARD->value);
                $engine = Engine::of(
                    Board::of(
                        $properties['pieces'],
                        $properties['trait'],
                        $properties['enPassant'],
                        $properties['halfmove'],
                        $properties['fullmove']
                    )
                );
                break 2;
            case '3':
                exit(0);
            default:
                throw new InvalidArgumentException('Invalid option');
        }
    } catch (InvalidArgumentException $e) {
        echo 'Warning : ' . $e->getMessage() . PHP_EOL;
        continue;
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage() . PHP_EOL;
        exit(1);
    }
}

Display::clearScreen();

### Game loop

while (true) {
    try {
        Display::board($engine->board());

        echo $engine->board()->currentTrait()->name . ' to play' . PHP_EOL;
        $input = readline('Enter move (e.g. e2e4|e7e8Q for promotion): ');

        if ($input === 'exit') {
            echo 'Goodbye!' . PHP_EOL;
            exit(0);
        }

        Display::clearScreen();
        $res = $engine->userMove($input);

        switch ($res) {
            case GameStatus::WHITE_MATES:
                Display::board($engine->board());
                echo 'White mates' . PHP_EOL;
                exit(0);
            case GameStatus::BLACK_MATES:
                Display::board($engine->board());
                echo 'Black mates' . PHP_EOL;
                exit(0);
            case GameStatus::STALEMATE:
                Display::board($engine->board());
                echo 'Stalemate' . PHP_EOL;
                exit(0);
            case GameStatus::CONTINUE:
                break;
        }
    } catch (IllegalMove|InvalidArgumentException $e) {
        echo 'Warning : ' . $e->getMessage() . PHP_EOL;
        continue;
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage() . PHP_EOL;
        exit(1);
    }
}
