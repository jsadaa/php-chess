<?php

declare(strict_types=1);

require './vendor/autoload.php';

use App\Element\Board;
use App\Engine\Engine;
use App\Service\Display;

$engine = Engine::of(Board::new());
$engine->start();

Display::board($engine->board());

while (true) {
    $input = readline('Enter move: (e.g. e2e4) ');
    if ($input === 'exit') {
        break;
    }

    Display::clearScreen();
    Display::board($engine->userMove($input));
}
