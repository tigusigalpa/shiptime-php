<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents notes and custom fields
 */
class Notes
{
    /**
     * @param string|null $internalNotes Internal notes (max 21,000 characters)
     * @param string|null $customField1 Custom field 1 (max 250 characters)
     * @param string|null $customField2 Custom field 2 (max 250 characters)
     * @param string|null $customField3 Custom field 3 (max 250 characters)
     */
    public function __construct(
        public readonly ?string $internalNotes = null,
        public readonly ?string $customField1 = null,
        public readonly ?string $customField2 = null,
        public readonly ?string $customField3 = null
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
            internalNotes: $data['internalNotes'] ?? null,
            customField1: $data['customField1'] ?? null,
            customField2: $data['customField2'] ?? null,
            customField3: $data['customField3'] ?? null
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

        if ($this->internalNotes !== null) {
            $data['internalNotes'] = $this->internalNotes;
        }
        if ($this->customField1 !== null) {
            $data['customField1'] = $this->customField1;
        }
        if ($this->customField2 !== null) {
            $data['customField2'] = $this->customField2;
        }
        if ($this->customField3 !== null) {
            $data['customField3'] = $this->customField3;
        }

        return $data;
    }
}
