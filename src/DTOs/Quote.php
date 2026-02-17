<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a shipping quote
 */
class Quote
{
    /**
     * @param MoneyAmount|null $baseCharge Base charge
     * @param array<Surcharge>|null $surcharges Surcharges
     * @param array<Tax>|null $taxes Taxes
     * @param MoneyAmount|null $totalCharge Total charge
     * @param MoneyAmount|null $totalBeforeTaxes Total before taxes
     * @param float|null $exchangeRate Exchange rate
     * @param string|null $carrierId Carrier ID
     * @param string|null $carrierName Carrier name
     * @param string|null $serviceId Service ID
     * @param string|null $serviceName Service name
     * @param int|null $transitDays Transit time in days
     * @param int|null $transitDaysMax Transit time max days
     * @param string|null $transitUnit Transit units
     * @param string|null $cutoffTime Pickup cutoff time
     * @param string|null $accessTimeInterval Access time interval
     * @param string|null $serviceTerms Terms of service
     * @param string|null $quoteId Quote ID
     * @param bool|null $isShipTimeCarrier Is ShipTime carrier
     */
    public function __construct(
        public readonly ?MoneyAmount $baseCharge = null,
        public readonly ?array $surcharges = null,
        public readonly ?array $taxes = null,
        public readonly ?MoneyAmount $totalCharge = null,
        public readonly ?MoneyAmount $totalBeforeTaxes = null,
        public readonly ?float $exchangeRate = null,
        public readonly ?string $carrierId = null,
        public readonly ?string $carrierName = null,
        public readonly ?string $serviceId = null,
        public readonly ?string $serviceName = null,
        public readonly ?int $transitDays = null,
        public readonly ?int $transitDaysMax = null,
        public readonly ?string $transitUnit = null,
        public readonly ?string $cutoffTime = null,
        public readonly ?string $accessTimeInterval = null,
        public readonly ?string $serviceTerms = null,
        public readonly ?string $quoteId = null,
        public readonly ?bool $isShipTimeCarrier = null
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
            taxes: $taxes,
            totalCharge: isset($data['totalCharge']) ? MoneyAmount::fromArray($data['totalCharge']) : null,
            totalBeforeTaxes: isset($data['totalBeforeTaxes']) ? MoneyAmount::fromArray($data['totalBeforeTaxes']) : null,
            exchangeRate: $data['exchangeRate'] ?? null,
            carrierId: $data['carrierId'] ?? null,
            carrierName: $data['carrierName'] ?? null,
            serviceId: $data['serviceId'] ?? null,
            serviceName: $data['serviceName'] ?? null,
            transitDays: $data['transitDays'] ?? null,
            transitDaysMax: $data['transitDaysMax'] ?? null,
            transitUnit: $data['transitUnit'] ?? null,
            cutoffTime: $data['cutoffTime'] ?? null,
            accessTimeInterval: $data['accessTimeInterval'] ?? null,
            serviceTerms: $data['serviceTerms'] ?? null,
            quoteId: $data['quoteId'] ?? null,
            isShipTimeCarrier: $data['isShipTimeCarrier'] ?? null
        );
    }
}
