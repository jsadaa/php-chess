<?php

declare(strict_types=1);

require './vendor/autoload.php';

use App\Engine\Engine;
use App\Game\Element\Board;
use App\Service\Display;

ini_set('memory_limit', '512M');

$engine = Engine::of(Board::new());
$engine->start();

Display::clearScreen();
Display::board($engine->board());

while (true) {
    echo 'Current player: ' . $engine->board()->currentColor()->name . PHP_EOL;
    $input = readline('Enter move: (e.g. e2e4) ');
    if ($input === 'exit') {
        break;
    }

    Display::clearScreen();
    Display::board($engine->userMove($input));
}
