<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a box
 */
class BoxResponse
{
    /**
     * @param int|null $boxId Box ID
     * @param string|null $boxType Box type
     * @param string|null $name Name
     * @param int|null $length Length
     * @param int|null $width Width
     * @param int|null $height Height
     * @param float|null $weight Weight
     */
    public function __construct(
        public readonly ?int $boxId = null,
        public readonly ?string $boxType = null,
        public readonly ?string $name = null,
        public readonly ?int $length = null,
        public readonly ?int $width = null,
        public readonly ?int $height = null,
        public readonly ?float $weight = null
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
            boxId: $data['boxId'] ?? null,
            boxType: $data['boxType'] ?? null,
            name: $data['name'] ?? null,
            length: $data['length'] ?? null,
            width: $data['width'] ?? null,
            height: $data['height'] ?? null,
            weight: $data['weight'] ?? null
        );
    }
}
