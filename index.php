<?php

declare(strict_types=1);

require './vendor/autoload.php';

use App\Engine\Engine;
use App\Exception\IllegalMove;
use App\Game\Element\Board;
use App\Service\Display;

ini_set('memory_limit', '512M');

$engine = Engine::of(Board::new());
$engine->start();

Display::clearScreen();

while (true) {
    Display::board($engine->board());

    echo 'Current player: ' . $engine->board()->currentColor()->name . PHP_EOL;
    $input = readline('Enter move: (e.g. e2e4) ');
    if ($input === 'exit') {
        echo 'Goodbye!' . PHP_EOL;
        exit(0);
    }

    Display::clearScreen();

    try {
        $engine->userMove($input);
    } catch (IllegalMove $e) {
        echo 'Error: ' . $e->getMessage() . PHP_EOL;
        continue;
    } catch (\Exception $e) {
        echo 'Error: ' . $e->getMessage() . PHP_EOL;
        exit(1);
    }
}
