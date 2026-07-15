<?php

namespace PhoneMyatKyaw\BladeDatePickers\Tests\Feature;

use Illuminate\Support\Facades\Blade;
use PhoneMyatKyaw\BladeDatePickers\Tests\TestCase;

class ComponentRenderTest extends TestCase
{
    public function test_date_picker_renders_successfully()
    {
        $rendered = Blade::render('<x-date-picker name="test_date" />');
        
        $this->assertStringContainsString('name="test_date"', $rendered);
        $this->assertStringContainsString('x-data="datePicker', $rendered);
    }

    public function test_datetime_picker_renders_successfully()
    {
        $rendered = Blade::render('<x-datetime-picker name="test_datetime" />');
        
        $this->assertStringContainsString('name="test_datetime"', $rendered);
        $this->assertStringContainsString('x-data="datetimePicker', $rendered);
    }

    public function test_date_range_picker_renders_successfully()
    {
        $rendered = Blade::render('<x-date-range-picker name="test_range" />');
        
        $this->assertStringContainsString('name="test_range"', $rendered);
        $this->assertStringContainsString('x-data="dateRangePicker', $rendered);
    }
}
