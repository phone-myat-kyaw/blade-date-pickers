<?php

namespace PhoneMyatKyaw\BladeDatePickers\View\Components;

use Illuminate\View\Component;

class DateTimePicker extends Component
{
    public string $name;
    public string $id;
    public ?string $value;
    public ?string $placeholder;
    public string $format;
    public string $displayFormat;
    public ?string $minDate;
    public ?string $maxDate;
    public bool $disabled;
    public bool $required;
    public string $jsBundle;

    public function __construct(
        string $name,
        ?string $id = null,
        ?string $value = null,
        ?string $placeholder = 'Select date & time',
        string $format = 'YYYY-MM-DD HH:mm:ss',
        ?string $displayFormat = null,
        ?string $minDate = null,
        ?string $maxDate = null,
        bool $disabled = false,
        bool $required = false
    ) {
        $this->name = $name;
        $this->id = $id ?? $name;
        $this->value = $value;
        $this->placeholder = $placeholder;
        $this->format = $format;
        $this->displayFormat = $displayFormat ?? 'YYYY-MM-DD HH:mm';
        $this->minDate = $minDate;
        $this->maxDate = $maxDate;
        $this->disabled = $disabled;
        $this->required = $required;
        
        $jsPath = __DIR__ . '/../../../resources/dist/blade-date-pickers.js';
        $this->jsBundle = file_exists($jsPath) ? file_get_contents($jsPath) : '';
    }

    public function render()
    {
        return view('blade-date-pickers::components.datetime-picker');
    }
}
