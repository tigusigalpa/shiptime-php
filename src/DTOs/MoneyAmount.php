<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

use Tigusigalpa\ShipTime\Enums\Currency;

/**
 * Represents a money amount with currency
 */
class MoneyAmount
{
    /**
     * @param Currency $currency Currency (USD or CAD)
     * @param int $amount Money amount in cents
     */
    public function __construct(
        public readonly Currency $currency,
        public readonly int $amount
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
            currency: Currency::from($data['currency']),
            amount: $data['amount']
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
            'currency' => $this->currency->value,
            'amount' => $this->amount,
        ];
    }
}
