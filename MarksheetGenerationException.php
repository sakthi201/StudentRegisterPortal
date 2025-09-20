<?php

namespace App\Exceptions;

use Exception;

class MarksheetGenerationException extends Exception
{
    public function register(): void
{
    $this->renderable(function (MarksheetGenerationException $e) {
        return response()->view('errors.marksheet', [], 500);
    });
}
}
