<?php

namespace App\Services\Tax;

use RuntimeException;

/** A required rate is not configured. The calculator stops rather than guessing. */
class MissingRateException extends RuntimeException
{
}
