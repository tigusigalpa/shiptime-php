<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a response from a cancellation request
 */
class CancelResponse
{
    /**
     * @param bool|null $success Whether the cancellation was successful
     * @param array<string>|null $messages Response messages
     */
    public function __construct(
        public readonly ?bool $success = null,
        public readonly ?array $messages = null
    ) {
    }

    /**
     * Create from array
     *
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            success: $data['success'] ?? null,
            messages: $data['messages'] ?? null
        );
    }
}
