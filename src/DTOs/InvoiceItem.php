<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents an item in a customs invoice
 */
class InvoiceItem
{
    /**
     * @param int $quantity Quantity of the item
     * @param string $code HS Code (6-10 characters)
     * @param string $description Description of the item (max 50 characters)
     * @param string $origin Country of origin
     * @param string $provinceOrState Province of origin
     * @param int $unitPrice Unit price in cents
     * @param float|null $weight Weight of one line item
     */
    public function __construct(
        public readonly int $quantity,
        public readonly string $code,
        public readonly string $description,
        public readonly string $origin,
        public readonly string $provinceOrState,
        public readonly int $unitPrice,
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
            quantity: $data['quantity'],
            code: $data['code'],
            description: $data['description'],
            origin: $data['origin'],
            provinceOrState: $data['provinceOrState'],
            unitPrice: $data['unitPrice'],
            weight: $data['weight'] ?? null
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
            'quantity' => $this->quantity,
            'code' => $this->code,
            'description' => $this->description,
            'origin' => $this->origin,
            'provinceOrState' => $this->provinceOrState,
            'unitPrice' => $this->unitPrice,
        ];

        if ($this->weight !== null) {
            $data['weight'] = $this->weight;
        }

        return $data;
    }
}
