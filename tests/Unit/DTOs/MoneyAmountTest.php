<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Tests\Unit\DTOs;

use PHPUnit\Framework\TestCase;
use Tigusigalpa\ShipTime\DTOs\MoneyAmount;
use Tigusigalpa\ShipTime\Enums\Currency;

class MoneyAmountTest extends TestCase
{
    public function test_can_create_money_amount(): void
    {
        $money = new MoneyAmount(
            currency: Currency::USD,
            amount: 1500
        );

        $this->assertSame(Currency::USD, $money->currency);
        $this->assertSame(1500, $money->amount);
    }

    public function test_can_create_from_array(): void
    {
        $data = [
            'currency' => 'CAD',
            'amount' => 2500,
        ];

        $money = MoneyAmount::fromArray($data);

        $this->assertSame(Currency::CAD, $money->currency);
        $this->assertSame(2500, $money->amount);
    }

    public function test_can_convert_to_array(): void
    {
        $money = new MoneyAmount(
            currency: Currency::USD,
            amount: 1500
        );

        $array = $money->toArray();

        $this->assertSame('USD', $array['currency']);
        $this->assertSame(1500, $array['amount']);
    }
}
