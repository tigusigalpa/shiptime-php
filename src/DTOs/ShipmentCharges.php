<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents shipment charges
 */
class ShipmentCharges
{
    /**
     * @param MoneyAmount|null $baseCharge Base charge
     * @param array<Surcharge>|null $surcharges Surcharges
     * @param array<Tax>|null $taxes Taxes
     */
    public function __construct(
        public readonly ?MoneyAmount $baseCharge = null,
        public readonly ?array $surcharges = null,
        public readonly ?array $taxes = null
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
        $surcharges = null;
        if (isset($data['surcharges'])) {
            $surcharges = array_map(fn(array $s) => Surcharge::fromArray($s), $data['surcharges']);
        }

        $taxes = null;
        if (isset($data['taxes'])) {
            $taxes = array_map(fn(array $t) => Tax::fromArray($t), $data['taxes']);
        }

        return new self(
            baseCharge: isset($data['baseCharge']) ? MoneyAmount::fromArray($data['baseCharge']) : null,
            surcharges: $surcharges,
            taxes: $taxes
        );
    }
}
