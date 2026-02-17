<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents package dimensions
 */
class Dimensions
{
    /**
     * @param int $length Length
     * @param int $width Width
     * @param int $height Height
     */
    public function __construct(
        public readonly int $length,
        public readonly int $width,
        public readonly int $height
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
            length: $data['length'],
            width: $data['width'],
            height: $data['height']
        );
    }

    /**
     * Convert to array
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'length' => $this->length,
            'width' => $this->width,
            'height' => $this->height,
        ];
    }
}
