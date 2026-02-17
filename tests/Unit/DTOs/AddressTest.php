<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Tests\Unit\DTOs;

use PHPUnit\Framework\TestCase;
use Tigusigalpa\ShipTime\DTOs\Address;

class AddressTest extends TestCase
{
    public function test_can_create_address(): void
    {
        $address = new Address(
            companyName: 'Test Company',
            streetAddress: '123 Main St',
            city: 'New York',
            countryCode: 'US',
            state: 'NY',
            postalCode: '10001',
            attention: 'John Doe',
            phone: '555-1234'
        );

        $this->assertSame('Test Company', $address->companyName);
        $this->assertSame('123 Main St', $address->streetAddress);
        $this->assertSame('New York', $address->city);
    }

    public function test_can_create_from_array(): void
    {
        $data = [
            'companyName' => 'Test Company',
            'streetAddress' => '123 Main St',
            'city' => 'New York',
            'countryCode' => 'US',
            'state' => 'NY',
            'postalCode' => '10001',
            'attention' => 'John Doe',
            'phone' => '555-1234',
            'email' => 'test@example.com',
        ];

        $address = Address::fromArray($data);

        $this->assertSame('Test Company', $address->companyName);
        $this->assertSame('test@example.com', $address->email);
    }

    public function test_can_convert_to_array(): void
    {
        $address = new Address(
            companyName: 'Test Company',
            streetAddress: '123 Main St',
            city: 'New York',
            countryCode: 'US',
            state: 'NY',
            postalCode: '10001',
            attention: 'John Doe',
            phone: '555-1234',
            email: 'test@example.com'
        );

        $array = $address->toArray();

        $this->assertArrayHasKey('companyName', $array);
        $this->assertArrayHasKey('email', $array);
        $this->assertSame('test@example.com', $array['email']);
    }
}
