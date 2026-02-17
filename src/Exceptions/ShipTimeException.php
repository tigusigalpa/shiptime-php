<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Exceptions;

use Exception;

/**
 * Base exception class for all ShipTime API errors
 */
class ShipTimeException extends Exception
{
    /**
     * @param string $message
     * @param int $code
     * @param \Throwable|null $previous
     */
    public function __construct(string $message = '', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
