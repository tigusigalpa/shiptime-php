<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

use Tigusigalpa\ShipTime\Enums\DutiesPaidBy;

/**
 * Represents duties and taxes information
 */
class DutiesAndTaxes
{
    /**
     * @param bool $dutiable Is the shipment dutiable
     * @param DutiesPaidBy|null $paidBy Who pays duties and taxes
     */
    public function __construct(
        public readonly bool $dutiable,
        public readonly ?DutiesPaidBy $paidBy = null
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
            dutiable: $data['dutiable'],
            paidBy: isset($data['paidBy']) ? DutiesPaidBy::from($data['paidBy']) : null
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
            'dutiable' => $this->dutiable,
        ];

        if ($this->paidBy !== null) {
            $data['paidBy'] = $this->paidBy->value;
        }

        return $data;
    }
}
