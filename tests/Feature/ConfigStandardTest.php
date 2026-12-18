<?php

declare(strict_types=1);

namespace ITHilbert\Customer\Tests\Feature;

use ITHilbert\Customer\CustomerServiceProvider;
use ITHilbert\Customer\Tests\TestCase;

class ConfigStandardTest extends TestCase
{
    // AK3 (#4264): ohne App-Config gelten die Vorlagewerte des Pakets
    public function test_ohne_app_config_liefert_customer_die_vorlagewerte(): void
    {
        $this->assertSame('760', config('customer.hourly_rate'));
        $this->assertSame('1', config('customer.mileage_allowance'));
    }

    // AK3 (#4264): eine App-Config gewinnt gegen den Paketstandard
    public function test_app_config_von_customer_bleibt_erhalten(): void
    {
        config()->set('customer', ['hourly_rate' => '95']);

        (new CustomerServiceProvider($this->app))->register();

        $this->assertSame('95', config('customer.hourly_rate'));
        $this->assertSame('1', config('customer.mileage_allowance'));
    }
}
