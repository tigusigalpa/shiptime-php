<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a line item in a shipment
 */
class LineItem
{
    /**
     * @param float $length Length of the package
     * @param float $width Width of the package
     * @param float $height Height of the package
     * @param float $weight Weight of the package
     * @param MoneyAmount|null $declaredValue Declared value for insurance
     * @param string|null $description Description of the item
     * @param string|null $nmfcCode National Motor Freight Classification Code
     * @param string|null $freightClass Freight class for international pallets
     */
    public function __construct(
        public readonly float $length,
        public readonly float $width,
        public readonly float $height,
        public readonly float $weight,
        public readonly ?MoneyAmount $declaredValue = null,
        public readonly ?string $description = null,
        public readonly ?string $nmfcCode = null,
        public readonly ?string $freightClass = null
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
            height: $data['height'],
            weight: $data['weight'],
            declaredValue: isset($data['declaredValue']) ? MoneyAmount::fromArray($data['declaredValue']) : null,
            description: $data['description'] ?? null,
            nmfcCode: $data['nmfcCode'] ?? null,
            freightClass: $data['freightClass'] ?? null
        );
    }

    /**
     * Convert to array
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'length' => $this->length,
            'width' => $this->width,
            'height' => $this->height,
            'weight' => $this->weight,
        ];

        if ($this->declaredValue !== null) {
            $data['declaredValue'] = $this->declaredValue->toArray();
        }
        if ($this->description !== null) {
            $data['description'] = $this->description;
        }
        if ($this->nmfcCode !== null) {
            $data['nmfcCode'] = $this->nmfcCode;
        }
        if ($this->freightClass !== null) {
            $data['freightClass'] = $this->freightClass;
        }

        return $data;
    }
}
