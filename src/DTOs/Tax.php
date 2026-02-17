<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a tax
 */
class Tax
{
    /**
     * @param MoneyAmount $price Price
     * @param string $code Tax code
     * @param string $name Tax name
     */
    public function __construct(
        public readonly MoneyAmount $price,
        public readonly string $code,
        public readonly string $name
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
            price: MoneyAmount::fromArray($data['price']),
            code: $data['code'],
            name: $data['name']
        );
    }
}
