<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown inside the accept transaction when the request can no longer be
 * accepted (already answered, slot taken, slot in the past). The transaction
 * rolls back and the message is shown to the tutor.
 */
class BookingConflictException extends RuntimeException
{
}
