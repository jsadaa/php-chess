<?php

declare(strict_types=1);

require './vendor/autoload.php';

use App\Element\Board;
use App\Service\Printer;

$board = new Board();
$board->init();

Printer::board($board);
