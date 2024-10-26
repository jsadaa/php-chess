<?php

declare(strict_types=1);

require './vendor/autoload.php';

use App\Engine\Engine;
use App\Exception\IllegalMove;
use App\Game\Board;
use App\Service\Display;

$engine = Engine::of(Board::new());
$engine->start();

Display::clearScreen();

while (true) {
    Display::board($engine->board());

    echo 'Current player: ' . $engine->board()->currentColor()->name . PHP_EOL;
    $input = readline('Enter move: (e.g. e2e4 | e7e8Q for promotion) or "exit" to quit: ');
    if ($input === 'exit') {
        echo 'Goodbye!' . PHP_EOL;
        exit(0);
    }

    Display::clearScreen();

    try {
        $engine->userMove($input);
    } catch (IllegalMove|InvalidArgumentException $e) {
        echo 'Error: ' . $e->getMessage() . PHP_EOL;
        continue;
    } catch (\Exception $e) {
        echo 'Error: ' . $e->getMessage() . PHP_EOL;
        exit(1);
    }
}
