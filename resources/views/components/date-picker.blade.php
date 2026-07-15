@once
    <script>
        {!! $jsBundle !!}
    </script>
@endonce

<div x-data="datePicker({
    value: @js($value),
    format: @js($format),
    displayFormat: @js($displayFormat)
})"
     x-ref="container"
     class="relative w-full"
     @click.outside="open = false"
     {{ $attributes }}
>
    <!-- Hidden input to submit the actual value -->
    <input type="hidden" name="{{ $name }}" id="{{ $id }}" :value="value" @if($required) required @endif @if($disabled) disabled @endif>

    <!-- Trigger input -->
    <div class="relative">
        <input type="text"
               readonly
               x-ref="input"
               :value="displayText"
               placeholder="{{ $placeholder }}"
               @click="open = !open"
               @class([
                   'w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-zinc-900 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2 pl-3 pr-10 cursor-pointer',
                   'opacity-50 cursor-not-allowed' => $disabled
               ])
               @if($disabled) disabled @endif
        >
        
        <!-- Right side icon (Calendar or Clear) -->
        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
            <template x-if="value && !@js($disabled)">
                <button type="button" @click.stop="clear()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </template>
            <template x-if="!value || @js($disabled)">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
            </template>
        </div>
    </div>

    <!-- Dropdown popover -->
    <div x-show="open"
         x-ref="dropdown"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute z-50 bg-white dark:bg-zinc-950 border border-gray-200 dark:border-gray-800 rounded-xl shadow-xl p-4 w-72"
         x-cloak
         style="display: none; position: fixed; top: 0; left: 0; visibility: hidden;"
    >
        <!-- Month navigation header -->
        <div class="flex items-center justify-between mb-4">
            <button type="button" @click="prevMonth()" class="p-1 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-zinc-800">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>
            <span class="text-sm font-semibold text-gray-800 dark:text-gray-200" x-text="dayjs().year(currentYear).month(currentMonth).format('MMMM YYYY')"></span>
            <button type="button" @click="nextMonth()" class="p-1 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-zinc-800">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </button>
        </div>

        <!-- Weekdays header -->
        <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-gray-400 dark:text-gray-500 mb-2">
            <div>Su</div>
            <div>Mo</div>
            <div>Tu</div>
            <div>We</div>
            <div>Th</div>
            <div>Fr</div>
            <div>Sa</div>
        </div>

        <!-- Days grid -->
        <div class="grid grid-cols-7 gap-1 text-center">
            <template x-for="day in days" :key="day.dateString">
                <button type="button"
                        @click="selectDate(day.dateString)"
                        :class="{
                            'w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all focus:outline-none': true,
                            'text-gray-300 dark:text-gray-700': !day.isCurrentMonth && !isSelected(day.dateString),
                            'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-zinc-800': day.isCurrentMonth && !isSelected(day.dateString),
                            'border border-indigo-600 dark:border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold': day.isToday && !isSelected(day.dateString),
                            'bg-indigo-600 dark:bg-indigo-500 text-white font-semibold hover:bg-indigo-700 dark:hover:bg-indigo-600': isSelected(day.dateString)
                        }"
                        x-text="dayjs(day.dateString).date()"
                ></button>
            </template>
        </div>
    </div>
</div>
