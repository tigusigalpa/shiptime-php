<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a package
 */
class Package
{
    /**
     * @param string|null $boxId Reference to pre-defined box
     * @param float|null $weight Package weight
     * @param Dimensions|null $dimensions Package dimensions
     * @param string|null $type Package type
     * @param float|null $insuredValue Insurance value
     * @param string|null $description Package description
     * @param array<Item>|null $items Items in this package
     */
    public function __construct(
        public readonly ?string $boxId = null,
        public readonly ?float $weight = null,
        public readonly ?Dimensions $dimensions = null,
        public readonly ?string $type = null,
        public readonly ?float $insuredValue = null,
        public readonly ?string $description = null,
        public readonly ?array $items = null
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
        $items = null;
        if (isset($data['items'])) {
            $items = array_map(fn(array $item) => Item::fromArray($item), $data['items']);
        }

        return new self(
            boxId: $data['boxId'] ?? null,
            weight: $data['weight'] ?? null,
            dimensions: isset($data['dimensions']) ? Dimensions::fromArray($data['dimensions']) : null,
            type: $data['type'] ?? null,
            insuredValue: $data['insuredValue'] ?? null,
            description: $data['description'] ?? null,
            items: $items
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

        if ($this->boxId !== null) {
            $data['boxId'] = $this->boxId;
        }
        if ($this->weight !== null) {
            $data['weight'] = $this->weight;
        }
        if ($this->dimensions !== null) {
            $data['dimensions'] = $this->dimensions->toArray();
        }
        if ($this->type !== null) {
            $data['type'] = $this->type;
        }
        if ($this->insuredValue !== null) {
            $data['insuredValue'] = $this->insuredValue;
        }
        if ($this->description !== null) {
            $data['description'] = $this->description;
        }
        if ($this->items !== null) {
            $data['items'] = array_map(fn(Item $item) => $item->toArray(), $this->items);
        }

        return $data;
    }
}
