<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

use Tigusigalpa\ShipTime\Enums\Currency;
use Tigusigalpa\ShipTime\Enums\ReasonForExport;

/**
 * Represents a customs invoice
 */
class CustomsInvoice
{
    /**
     * @param DutiesAndTaxes $dutiesAndTaxes Duties and taxes information
     * @param InvoiceContact|null $invoiceContact Invoice contact details
     * @param Currency|null $currency Currency of the invoice
     * @param array<InvoiceItem>|null $invoiceItems List of invoice items
     * @param ReasonForExport|null $reasonForExport Reason for export
     */
    public function __construct(
        public readonly DutiesAndTaxes $dutiesAndTaxes,
        public readonly ?InvoiceContact $invoiceContact = null,
        public readonly ?Currency $currency = null,
        public readonly ?array $invoiceItems = null,
        public readonly ?ReasonForExport $reasonForExport = null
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
        $invoiceItems = null;
        if (isset($data['invoiceItems'])) {
            $invoiceItems = array_map(
                fn(array $item) => InvoiceItem::fromArray($item),
                $data['invoiceItems']
            );
        }

        return new self(
            dutiesAndTaxes: DutiesAndTaxes::fromArray($data['dutiesAndTaxes']),
            invoiceContact: isset($data['invoiceContact']) ? InvoiceContact::fromArray($data['invoiceContact']) : null,
            currency: isset($data['currency']) ? Currency::from($data['currency']) : null,
            invoiceItems: $invoiceItems,
            reasonForExport: isset($data['reasonForExport']) ? ReasonForExport::from($data['reasonForExport']) : null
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
            'dutiesAndTaxes' => $this->dutiesAndTaxes->toArray(),
        ];

        if ($this->invoiceContact !== null) {
            $data['invoiceContact'] = $this->invoiceContact->toArray();
        }
        if ($this->currency !== null) {
            $data['currency'] = $this->currency->value;
        }
        if ($this->invoiceItems !== null) {
            $data['invoiceItems'] = array_map(fn(InvoiceItem $item) => $item->toArray(), $this->invoiceItems);
        }
        if ($this->reasonForExport !== null) {
            $data['reasonForExport'] = $this->reasonForExport->value;
        }

        return $data;
    }
}
