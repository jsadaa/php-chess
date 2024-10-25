<?php

namespace App\Service;

use App\Game\Element\Board;
use App\Game\Element\Meta\Color;
use App\Game\Element\Piece\Piece;

final readonly class Display
{
    public static function board(Board $board): void
    {
        $squaresCount = count($board->squareCases());

        self::setConsoleColorToGreen();
        Display::lettersRow();

        for ($i = 0; $i < $squaresCount; $i++) {
            $piece = $board->squareCases()[$i];

            if ($i % 8 === 0) {
                Display::rowNumber($i);
            }

            Display::separator();
            Display::piece($piece);

            if (in_array($i, [7, 15, 23, 31, 39, 47, 55, 63])) {
                Display::separator();
                Display::rowNumber($i - 7);
                echo PHP_EOL;
            }
        }

        Display::lettersRow();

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

    private static function separator(): void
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

    private static function setConsoleColorToBlack(): void
    {
        echo "\033[30m";
    }

    private static function piece(?Piece $piece): void
    {
        $piece !== null && $piece->color()->is(Color::WHITE) ?
            self::setConsoleColorToWhite() :
            self::setConsoleColorToBlack();
        echo Icon::fromPiece($piece)->value . " ";
        self::setConsoleColorToGreen();
    }

    public static function clearScreen(): void
    {
        echo chr(27) . chr(91) . 'H' . chr(27) . chr(91) . 'J';
    }
}