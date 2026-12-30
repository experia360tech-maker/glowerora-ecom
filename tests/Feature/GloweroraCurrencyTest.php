<?php

namespace Tests\Feature;

use App\Support\Money;
use Tests\TestCase;

class GloweroraCurrencyTest extends TestCase
{
    public function test_indian_grouping_and_paise(): void
    {
        config(['shop.currency' => 'INR']);
        $this->assertSame('₹1,000', Money::format(1000));
        $this->assertSame('₹1,23,456.78', Money::format('123456.78'));
        $this->assertSame('₹0', Money::format(0));
    }
}
