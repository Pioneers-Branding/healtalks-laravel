<?php

namespace App\Exceptions;

use Illuminate\Http\Request;
use RuntimeException;

/** A problem the visitor can act on. The message is shown to them. The code is the HTTP status. */
class BookingException extends RuntimeException
{
    public function __construct(string $message, int $status = 422)
    {
        parent::__construct($message, $status);
    }

    public function report(): bool
    {
        return true; // expected, so don't log it
    }

    public function render(Request $request)
    {
        return $request->is('api/*')
            ? response()->json(['error' => $this->getMessage()], $this->getCode())
            : back(303)->withInput($request->except('password', 'current_password'))->with('error', $this->getMessage());
    }
}
