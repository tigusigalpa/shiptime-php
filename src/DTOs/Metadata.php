<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents metadata for an order
 */
class Metadata
{
    /**
     * @param string|null $ref1 Reference 1 (max 250 characters)
     * @param string|null $ref2 Reference 2 (max 250 characters)
     * @param Notes|null $notes Additional notes
     */
    public function __construct(
        public readonly ?string $ref1 = null,
        public readonly ?string $ref2 = null,
        public readonly ?Notes $notes = null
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
            ref1: $data['ref1'] ?? null,
            ref2: $data['ref2'] ?? null,
            notes: isset($data['notes']) ? Notes::fromArray($data['notes']) : null
        );
    }

    /**
     * Convert to array
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->ref1 !== null) {
            $data['ref1'] = $this->ref1;
        }
        if ($this->ref2 !== null) {
            $data['ref2'] = $this->ref2;
        }
        if ($this->notes !== null) {
            $data['notes'] = $this->notes->toArray();
        }

        return $data;
    }
}
