<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a rate response
 */
class RateResponse
{
    /**
     * @param array<Quote>|null $availableRates List of available rates
     * @param array<string>|null $messages Messages
     */
    public function __construct(
        public readonly ?array $availableRates = null,
        public readonly ?array $messages = null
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
        $availableRates = null;
        if (isset($data['availableRates'])) {
            $availableRates = array_map(fn(array $rate) => Quote::fromArray($rate), $data['availableRates']);
        }

        return new self(
            availableRates: $availableRates,
            messages: $data['messages'] ?? null
        );
    }
}
