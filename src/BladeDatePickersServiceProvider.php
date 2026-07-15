<?php

namespace PhoneMyatKyaw\BladeDatePickers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class BladeDatePickersServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'blade-date-pickers');

        // Register class-based components
        Blade::component('date-picker', \PhoneMyatKyaw\BladeDatePickers\View\Components\DatePicker::class);
        Blade::component('datetime-picker', \PhoneMyatKyaw\BladeDatePickers\View\Components\DateTimePicker::class);
        Blade::component('date-range-picker', \PhoneMyatKyaw\BladeDatePickers\View\Components\DateRangePicker::class);

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/blade-date-pickers'),
            ], 'blade-date-pickers-views');
        }
    }
}
