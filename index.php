<?php

declare(strict_types=1);

require './vendor/autoload.php';

use App\Element\Board;
use App\Service\Display;

$board = Board::new();
$board->init();

Display::board($board);
