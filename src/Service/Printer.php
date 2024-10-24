<?php

namespace App\Service;

use App\Element\Board;

final readonly class Printer
{
    public static function board(Board $board): void
    {
        $count = count($board->squareCases());

        Printer::setConsoleColorToGreen();
        Printer::lettersRow();

        for ($i = 0; $i < $count; $i++) {
            $piece = $board->squareCases()[$i];

            if ($i % 8 === 0) {
                Printer::rowNumber($i);
            }

            Printer::pieceSeparator();
            Printer::piece($piece);

            if (in_array($i, $board->edges())) {
                Printer::endRowSeparator();
            }
        }

        Printer::lettersRow();

        echo PHP_EOL;
    }

    private static function lettersRow(): void
    {
        echo "    ";
        for ($i = 0; $i < 8; $i++) {
            echo chr(65 + $i) . "   ";
        }
        echo PHP_EOL;
    }

    private static function rowNumber(int $i): void
    {
        echo 8 - ($i / 8) . " ";
    }

    private static function endRowSeparator(): void
    {
        echo "|" . PHP_EOL;
    }

    private static function pieceSeparator(): void
    {
        echo "| ";
    }

    private static function setConsoleColorToGreen(): void
    {
        echo "\033[32m";
    }

    private static function setConsoleColorToWhite(): void
    {
        echo "\033[37m";
    }

    private static function piece($piece): void
    {
        Printer::setConsoleColorToWhite();
        echo Icon::fromPiece($piece)->value . " ";
        Printer::setConsoleColorToGreen();
    }
}