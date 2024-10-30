<?php

declare(strict_types=1);

require './vendor/autoload.php';

use App\Engine\Engine;
use App\Exception\IllegalMove;
use App\Game\Board;
use App\Game\Rules\GameStatus;
use App\Service\Display;

$engine = Engine::of(Board::new());
$engine->start();

Display::clearScreen();

while (true) {
    Display::board($engine->board());

    echo 'Current player: ' . $engine->board()->currentTrait()->name . PHP_EOL;
    $input = readline('Enter move: (e.g. e2e4 | e7e8Q for promotion) or "exit" to quit: ');
    if ($input === 'exit') {
        echo 'Goodbye!' . PHP_EOL;
        exit(0);
    }

    Display::clearScreen();

    try {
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
    } catch (\Exception $e) {
        echo 'Error: ' . $e->getMessage() . PHP_EOL;
        exit(1);
    }
}
