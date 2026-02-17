<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a pickup response
 */
class PickupResponse
{
    /**
     * @param bool|null $success Success status
     * @param array<string>|null $messages Messages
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
