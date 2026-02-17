<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents an item in a package
 */
class Item
{
    /**
     * @param string|null $name Product name
     * @param int|null $quantity Quantity of this item
     * @param string|null $sku SKU/product code
     * @param float|null $unitprice Unit price
     * @param string|null $hsCode HS Code for customs
     * @param Dimensions|null $dimensionsPerUnit Dimensions per unit
     * @param float|null $weightPerUnit Weight per unit
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?int $quantity = null,
        public readonly ?string $sku = null,
        public readonly ?float $unitprice = null,
        public readonly ?string $hsCode = null,
        public readonly ?Dimensions $dimensionsPerUnit = null,
        public readonly ?float $weightPerUnit = null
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
            name: $data['name'] ?? null,
            quantity: $data['quantity'] ?? null,
            sku: $data['sku'] ?? null,
            unitprice: $data['unitprice'] ?? null,
            hsCode: $data['hsCode'] ?? null,
            dimensionsPerUnit: isset($data['dimensionsPerUnit']) ? Dimensions::fromArray($data['dimensionsPerUnit']) : null,
            weightPerUnit: $data['weightPerUnit'] ?? null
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

        if ($this->name !== null) {
            $data['name'] = $this->name;
        }
        if ($this->quantity !== null) {
            $data['quantity'] = $this->quantity;
        }
        if ($this->sku !== null) {
            $data['sku'] = $this->sku;
        }
        if ($this->unitprice !== null) {
            $data['unitprice'] = $this->unitprice;
        }
        if ($this->hsCode !== null) {
            $data['hsCode'] = $this->hsCode;
        }
        if ($this->dimensionsPerUnit !== null) {
            $data['dimensionsPerUnit'] = $this->dimensionsPerUnit->toArray();
        }
        if ($this->weightPerUnit !== null) {
            $data['weightPerUnit'] = $this->weightPerUnit;
        }

        return $data;
    }
}
