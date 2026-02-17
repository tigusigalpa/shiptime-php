<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents proof of delivery information
 */
class ProofOfDelivery
{
    /**
     * @param string|null $location Location
     * @param string|null $signedBy Name of signee
     * @param string|null $timestamp Date and time of delivery
     * @param array|null $files Delivery documents
     */
    public function __construct(
        public readonly ?string $location = null,
        public readonly ?string $signedBy = null,
        public readonly ?string $timestamp = null,
        public readonly ?array $files = null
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
            location: $data['location'] ?? null,
            signedBy: $data['signedBy'] ?? null,
            timestamp: $data['timestamp'] ?? null,
            files: $data['files'] ?? null
        );
    }
}
