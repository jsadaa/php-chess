<?php

namespace App\Element\Meta;

enum Pos : int
{
    case A8 = 0;
    case B8 = 1;
    case C8 = 2;
    case D8 = 3;
    case E8 = 4;
    case F8 = 5;
    case G8 = 6;
    case H8 = 7;
    case A7 = 8;
    case B7 = 9;
    case C7 = 10;
    case D7 = 11;
    case E7 = 12;
    case F7 = 13;
    case G7 = 14;
    case H7 = 15;
    case A6 = 16;
    case B6 = 17;
    case C6 = 18;
    case D6 = 19;
    case E6 = 20;
    case F6 = 21;
    case G6 = 22;
    case H6 = 23;
    case A5 = 24;
    case B5 = 25;
    case C5 = 26;
    case D5 = 27;
    case E5 = 28;
    case F5 = 29;
    case G5 = 30;
    case H5 = 31;
    case A4 = 32;
    case B4 = 33;
    case C4 = 34;
    case D4 = 35;
    case E4 = 36;
    case F4 = 37;
    case G4 = 38;
    case H4 = 39;
    case A3 = 40;
    case B3 = 41;
    case C3 = 42;
    case D3 = 43;
    case E3 = 44;
    case F3 = 45;
    case G3 = 46;
    case H3 = 47;
    case A2 = 48;
    case B2 = 49;
    case C2 = 50;
    case D2 = 51;
    case E2 = 52;
    case F2 = 53;
    case G2 = 54;
    case H2 = 55;
    case A1 = 56;
    case B1 = 57;
    case C1 = 58;
    case D1 = 59;
    case E1 = 60;
    case F1 = 61;
    case G1 = 62;
    case H1 = 63;

    public function isAt(Pos $c): bool
    {
        return $this->value === $c->value;
    }

    public function toMailbox64(): int
    {
        return match ($this) {
            self::A8 => 21,
            self::B8 => 22,
            self::C8 => 23,
            self::D8 => 24,
            self::E8 => 25,
            self::F8 => 26,
            self::G8 => 27,
            self::H8 => 28,
            self::A7 => 31,
            self::B7 => 32,
            self::C7 => 33,
            self::D7 => 34,
            self::E7 => 35,
            self::F7 => 36,
            self::G7 => 37,
            self::H7 => 38,
            self::A6 => 41,
            self::B6 => 42,
            self::C6 => 43,
            self::D6 => 44,
            self::E6 => 45,
            self::F6 => 46,
            self::G6 => 47,
            self::H6 => 48,
            self::A5 => 51,
            self::B5 => 52,
            self::C5 => 53,
            self::D5 => 54,
            self::E5 => 55,
            self::F5 => 56,
            self::G5 => 57,
            self::H5 => 58,
            self::A4 => 61,
            self::B4 => 62,
            self::C4 => 63,
            self::D4 => 64,
            self::E4 => 65,
            self::F4 => 66,
            self::G4 => 67,
            self::H4 => 68,
            self::A3 => 71,
            self::B3 => 72,
            self::C3 => 73,
            self::D3 => 74,
            self::E3 => 75,
            self::F3 => 76,
            self::G3 => 77,
            self::H3 => 78,
            self::A2 => 81,
            self::B2 => 82,
            self::C2 => 83,
            self::D2 => 84,
            self::E2 => 85,
            self::F2 => 86,
            self::G2 => 87,
            self::H2 => 88,
            self::A1 => 91,
            self::B1 => 92,
            self::C1 => 93,
            self::D1 => 94,
            self::E1 => 95,
            self::F1 => 96,
            self::G1 => 97,
            self::H1 => 98,
        };
    }

    public static function fromMailbox64(int $value): Pos
    {
        return match ($value) {
            21 => self::A8,
            22 => self::B8,
            23 => self::C8,
            24 => self::D8,
            25 => self::E8,
            26 => self::F8,
            27 => self::G8,
            28 => self::H8,
            31 => self::A7,
            32 => self::B7,
            33 => self::C7,
            34 => self::D7,
            35 => self::E7,
            36 => self::F7,
            37 => self::G7,
            38 => self::H7,
            41 => self::A6,
            42 => self::B6,
            43 => self::C6,
            44 => self::D6,
            45 => self::E6,
            46 => self::F6,
            47 => self::G6,
            48 => self::H6,
            51 => self::A5,
            52 => self::B5,
            53 => self::C5,
            54 => self::D5,
            55 => self::E5,
            56 => self::F5,
            57 => self::G5,
            58 => self::H5,
            61 => self::A4,
            62 => self::B4,
            63 => self::C4,
            64 => self::D4,
            65 => self::E4,
            66 => self::F4,
            67 => self::G4,
            68 => self::H4,
            71 => self::A3,
            72 => self::B3,
            73 => self::C3,
            74 => self::D3,
            75 => self::E3,
            76 => self::F3,
            77 => self::G3,
            78 => self::H3,
            81 => self::A2,
            82 => self::B2,
            83 => self::C2,
            84 => self::D2,
            85 => self::E2,
            86 => self::F2,
            87 => self::G2,
            88 => self::H2,
            91 => self::A1,
            92 => self::B1,
            93 => self::C1,
            94 => self::D1,
            95 => self::E1,
            96 => self::F1,
            97 => self::G1,
            98 => self::H1,
            default => throw new \InvalidArgumentException("Invalid mailbox64 value: $value"),
        };
    }

    public static function fromMailbox120(int $value): Pos
    {
        return match ($value) {
            0 => self::A8,
            1 => self::B8,
            2 => self::C8,
            3 => self::D8,
            4 => self::E8,
            5 => self::F8,
            6 => self::G8,
            7 => self::H8,
            8 => self::A7,
            9 => self::B7,
            10 => self::C7,
            11 => self::D7,
            12 => self::E7,
            13 => self::F7,
            14 => self::G7,
            15 => self::H7,
            16 => self::A6,
            17 => self::B6,
            18 => self::C6,
            19 => self::D6,
            20 => self::E6,
            21 => self::F6,
            22 => self::G6,
            23 => self::H6,
            24 => self::A5,
            25 => self::B5,
            26 => self::C5,
            27 => self::D5,
            28 => self::E5,
            29 => self::F5,
            30 => self::G5,
            31 => self::H5,
            32 => self::A4,
            33 => self::B4,
            34 => self::C4,
            35 => self::D4,
            36 => self::E4,
            37 => self::F4,
            38 => self::G4,
            39 => self::H4,
            40 => self::A3,
            41 => self::B3,
            42 => self::C3,
            43 => self::D3,
            44 => self::E3,
            45 => self::F3,
            46 => self::G3,
            47 => self::H3,
            48 => self::A2,
            49 => self::B2,
            50 => self::C2,
            51 => self::D2,
            52 => self::E2,
            53 => self::F2,
            54 => self::G2,
            55 => self::H2,
            56 => self::A1,
            57 => self::B1,
            58 => self::C1,
            59 => self::D1,
            60 => self::E1,
            61 => self::F1,
            62 => self::G1,
            63 => self::H1,
            default => throw new \InvalidArgumentException("Invalid mailbox120 value: $value"),
        };
    }

    public function add(int $value): Pos
    {
        return match ($this) {
            self::A8 => self::fromMailbox120(0 + $value),
            self::B8 => self::fromMailbox120(1 + $value),
            self::C8 => self::fromMailbox120(2 + $value),
            self::D8 => self::fromMailbox120(3 + $value),
            self::E8 => self::fromMailbox120(4 + $value),
            self::F8 => self::fromMailbox120(5 + $value),
            self::G8 => self::fromMailbox120(6 + $value),
            self::H8 => self::fromMailbox120(7 + $value),
            self::A7 => self::fromMailbox120(8 + $value),
            self::B7 => self::fromMailbox120(9 + $value),
            self::C7 => self::fromMailbox120(10 + $value),
            self::D7 => self::fromMailbox120(11 + $value),
            self::E7 => self::fromMailbox120(12 + $value),
            self::F7 => self::fromMailbox120(13 + $value),
            self::G7 => self::fromMailbox120(14 + $value),
            self::H7 => self::fromMailbox120(15 + $value),
            self::A6 => self::fromMailbox120(16 + $value),
            self::B6 => self::fromMailbox120(17 + $value),
            self::C6 => self::fromMailbox120(18 + $value),
            self::D6 => self::fromMailbox120(19 + $value),
            self::E6 => self::fromMailbox120(20 + $value),
            self::F6 => self::fromMailbox120(21 + $value),
            self::G6 => self::fromMailbox120(22 + $value),
            self::H6 => self::fromMailbox120(23 + $value),
            self::A5 => self::fromMailbox120(24 + $value),
            self::B5 => self::fromMailbox120(25 + $value),
            self::C5 => self::fromMailbox120(26 + $value),
            self::D5 => self::fromMailbox120(27 + $value),
            self::E5 => self::fromMailbox120(28 + $value),
            self::F5 => self::fromMailbox120(29 + $value),
            self::G5 => self::fromMailbox120(30 + $value),
            self::H5 => self::fromMailbox120(31 + $value),
            self::A4 => self::fromMailbox120(32 + $value),
            self::B4 => self::fromMailbox120(33 + $value),
            self::C4 => self::fromMailbox120(34 + $value),
            self::D4 => self::fromMailbox120(35 + $value),
            self::E4 => self::fromMailbox120(36 + $value),
            self::F4 => self::fromMailbox120(37 + $value),
            self::G4 => self::fromMailbox120(38 + $value),
            self::H4 => self::fromMailbox120(39 + $value),
            self::A3 => self::fromMailbox120(40 + $value),
            self::B3 => self::fromMailbox120(41 + $value),
            self::C3 => self::fromMailbox120(42 + $value),
            self::D3 => self::fromMailbox120(43 + $value),
            self::E3 => self::fromMailbox120(44 + $value),
            self::F3 => self::fromMailbox120(45 + $value),
            self::G3 => self::fromMailbox120(46 + $value),
            self::H3 => self::fromMailbox120(47 + $value),
            self::A2 => self::fromMailbox120(48 + $value),
            self::B2 => self::fromMailbox120(49 + $value),
            self::C2 => self::fromMailbox120(50 + $value),
            self::D2 => self::fromMailbox120(51 + $value),
            self::E2 => self::fromMailbox120(52 + $value),
            self::F2 => self::fromMailbox120(53 + $value),
            self::G2 => self::fromMailbox120(54 + $value),
            self::H2 => self::fromMailbox120(55 + $value),
            self::A1 => self::fromMailbox120(56 + $value),
            self::B1 => self::fromMailbox120(57 + $value),
            self::C1 => self::fromMailbox120(58 + $value),
            self::D1 => self::fromMailbox120(59 + $value),
            self::E1 => self::fromMailbox120(60 + $value),
            self::F1 => self::fromMailbox120(61 + $value),
            self::G1 => self::fromMailbox120(62 + $value),
            self::H1 => self::fromMailbox120(63 + $value),
        };
    }

    public function isWhitePawnStarting(): bool
    {
        return match ($this) {
            self::A2, self::B2, self::C2, self::D2, self::E2, self::F2, self::G2, self::H2 => true,
            default => false,
        };
    }

    public function isBlackPawnStarting(): bool
    {
        return match ($this) {
            self::A7, self::B7, self::C7, self::D7, self::E7, self::F7, self::G7, self::H7 => true,
            default => false,
        };
    }

    public function isWhitePawnDoubleMove(): bool
    {
        return match ($this) {
            self::A4, self::B4, self::C4, self::D4, self::E4, self::F4, self::G4, self::H4 => true,
            default => false,
        };
    }

    public function isBlackPawnDoubleMove(): bool
    {
        return match ($this) {
            self::A5, self::B5, self::C5, self::D5, self::E5, self::F5, self::G5, self::H5 => true,
            default => false,
        };
    }

    public function isWhitePawnPromotion(): bool
    {
        return match ($this) {
            self::A8, self::B8, self::C8, self::D8, self::E8, self::F8, self::G8, self::H8 => true,
            default => false,
        };
    }

    public function isBlackPawnPromotion(): bool
    {
        return match ($this) {
            self::A1, self::B1, self::C1, self::D1, self::E1, self::F1, self::G1, self::H1 => true,
            default => false,
        };
    }

    public function isWhiteKingCastlingKingSide(): bool
    {
        return match ($this) {
            self::G1 => true,
            default => false,
        };
    }

    public function isWhiteKingCastlingQueenSide(): bool
    {
        return match ($this) {
            self::C1 => true,
            default => false,
        };
    }

    public function isBlackKingCastlingKingSide(): bool
    {
        return match ($this) {
            self::G8 => true,
            default => false,
        };
    }

    public function isBlackKingCastlingQueenSide(): bool
    {
        return match ($this) {
            self::C8 => true,
            default => false,
        };
    }
}
