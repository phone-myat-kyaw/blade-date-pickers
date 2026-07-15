@once
    <script>
        {!! $jsBundle !!}
    </script>
    <style>
        /* Custom scrollbar hiding utility for maximum portability */
        .time-picker-scrollbar-hidden::-webkit-scrollbar {
            display: none !important;
        }
        .time-picker-scrollbar-hidden {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
    </style>
@endonce

<div x-data="datetimePicker({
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
        
        <!-- Right side icon (Clock/Calendar or Clear) -->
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
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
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

        <!-- Time Picker Section -->
        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-zinc-800 flex items-center justify-between">
            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 flex items-center gap-1">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Time
            </span>
            <div class="flex items-center gap-2">
                <!-- Custom Hour Dropdown & Typable Input -->
                <div x-data="{ openHours: false, openUpwards: false }" @click.outside="openHours = false" class="relative flex items-center">
                    <input type="text"
                           x-model="selectedHour"
                           @click="if (!openHours) { openHours = true; $el.blur(); const rect = $el.getBoundingClientRect(); openUpwards = (window.innerHeight - rect.bottom) < 135; } else { openHours = false; }"
                           @input="selectedHour = $event.target.value.replace(/[^0-9]/g, '').slice(0, 2); if(parseInt(selectedHour) > 23) selectedHour = '23'; updateTime()"
                           @blur="setTimeout(() => { selectedHour = selectedHour.padStart(2, '0'); updateTime(); }, 200)"
                           @change.stop=""
                           class="text-center text-xs bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-gray-800 rounded px-1.5 py-1 text-gray-800 dark:text-gray-200 font-semibold focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                           style="width: 36px;"
                    >
                    <!-- Floating Hours Selection Box (Positioned dynamically, hidden scrollbar, 4-item height, 80px width) -->
                    <div x-show="openHours"
                         x-transition
                         class="absolute right-0 z-50 bg-white dark:bg-zinc-900 border border-gray-200 dark:border-gray-800 rounded-lg shadow-lg flex flex-col py-1 time-picker-scrollbar-hidden"
                         :style="openUpwards 
                             ? 'display: none; max-height: 120px; width: 80px; overflow-y: auto; bottom: 100%; margin-bottom: 6px; top: auto;' 
                             : 'display: none; max-height: 120px; width: 80px; overflow-y: auto; top: 100%; margin-top: 6px; bottom: auto;'"
                    >
                        <template x-for="h in @js(array_map(fn($i) => sprintf('%02d', $i), range(0, 23)))" :key="h">
                            <button type="button"
                                    @click="selectedHour = h; updateTime(); openHours = false"
                                    :class="selectedHour === h ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-zinc-800'"
                                    class="w-full text-center px-3 py-1.5 text-xs transition-colors focus:outline-none"
                                    x-text="h"
                            ></button>
                        </template>
                    </div>
                </div>

                <span class="text-gray-400 dark:text-zinc-600">:</span>

                <!-- Custom Minute Dropdown & Typable Input -->
                <div x-data="{ openMinutes: false, openUpwards: false }" @click.outside="openMinutes = false" class="relative flex items-center">
                    <input type="text"
                           x-model="selectedMinute"
                           @click="if (!openMinutes) { openMinutes = true; $el.blur(); const rect = $el.getBoundingClientRect(); openUpwards = (window.innerHeight - rect.bottom) < 135; } else { openMinutes = false; }"
                           @input="selectedMinute = $event.target.value.replace(/[^0-9]/g, '').slice(0, 2); if(parseInt(selectedMinute) > 59) selectedMinute = '59'; updateTime()"
                           @blur="setTimeout(() => { selectedMinute = selectedMinute.padStart(2, '0'); updateTime(); }, 200)"
                           @change.stop=""
                           class="text-center text-xs bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-gray-800 rounded px-1.5 py-1 text-gray-800 dark:text-gray-200 font-semibold focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                           style="width: 36px;"
                    >
                    <!-- Floating Minutes Selection Box (Positioned dynamically, hidden scrollbar, 4-item height, 80px width) -->
                    <div x-show="openMinutes"
                         x-transition
                         class="absolute right-0 z-50 bg-white dark:bg-zinc-900 border border-gray-200 dark:border-gray-800 rounded-lg shadow-lg flex flex-col py-1 time-picker-scrollbar-hidden"
                         :style="openUpwards 
                             ? 'display: none; max-height: 120px; width: 80px; overflow-y: auto; bottom: 100%; margin-bottom: 6px; top: auto;' 
                             : 'display: none; max-height: 120px; width: 80px; overflow-y: auto; top: 100%; margin-top: 6px; bottom: auto;'"
                    >
                        <template x-for="m in @js(array_map(fn($i) => sprintf('%02d', $i), range(0, 59)))" :key="m">
                            <button type="button"
                                    @click="selectedMinute = m; updateTime(); openMinutes = false"
                                    :class="selectedMinute === m ? 'bg-indigo-600 text-white font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-zinc-800'"
                                    class="w-full text-center px-3 py-1.5 text-xs transition-colors focus:outline-none"
                                    x-text="m"
                            ></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
