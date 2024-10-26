<?php

namespace App\Exception;

class IllegalMove extends \Exception
{
    public function __construct(string $message = 'Illegal move', int $code = 0, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}