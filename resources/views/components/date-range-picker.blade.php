@once
    <script>
        {!! $jsBundle !!}
    </script>
@endonce

<div x-data="dateRangePicker({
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
                   'w-full min-w-[14rem] rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-zinc-900 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2 pl-3 pr-10 cursor-pointer',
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
         :class="{
             'w-48': !showCalendars,
             'w-auto': showCalendars
         }"
         class="absolute z-50 bg-white dark:bg-zinc-950 border border-gray-200 dark:border-gray-800 rounded-xl shadow-xl p-4 flex flex-col"
         x-cloak
         style="display: none; position: fixed; top: 0; left: 0; visibility: hidden;"
    >
        <div class="flex flex-col md:flex-row">
            <!-- Presets Panel -->
            @if($showPresets)
                <div :class="{
                         'pr-0 md:pr-4 border-b md:border-b-0 md:border-r border-gray-250 dark:border-zinc-800 pb-3 md:pb-0 mr-0 md:mr-4': showCalendars,
                         'border-b-0 pb-0 mr-0 pr-0': !showCalendars
                     }"
                     class="flex flex-col gap-1 w-full md:w-40 shrink-0"
                >
                    <button type="button"
                            @click="selectPreset('today')"
                            :class="{
                                'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-semibold': selectedPreset === 'today',
                                'text-gray-700 dark:text-gray-300': selectedPreset !== 'today'
                            }"
                            class="text-left text-xs px-2.5 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 font-medium"
                    >Today</button>

                    <button type="button"
                            @click="selectPreset('yesterday')"
                            :class="{
                                'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-semibold': selectedPreset === 'yesterday',
                                'text-gray-700 dark:text-gray-300': selectedPreset !== 'yesterday'
                            }"
                            class="text-left text-xs px-2.5 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 font-medium"
                    >Yesterday</button>

                    <button type="button"
                            @click="selectPreset('last7')"
                            :class="{
                                'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-semibold': selectedPreset === 'last7',
                                'text-gray-700 dark:text-gray-300': selectedPreset !== 'last7'
                            }"
                            class="text-left text-xs px-2.5 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 font-medium"
                    >Last 7 Days</button>

                    <button type="button"
                            @click="selectPreset('last30')"
                            :class="{
                                'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-semibold': selectedPreset === 'last30',
                                'text-gray-700 dark:text-gray-300': selectedPreset !== 'last30'
                            }"
                            class="text-left text-xs px-2.5 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 font-medium"
                    >Last 30 Days</button>

                    <button type="button"
                            @click="selectPreset('thisMonth')"
                            :class="{
                                'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-semibold': selectedPreset === 'thisMonth',
                                'text-gray-700 dark:text-gray-300': selectedPreset !== 'thisMonth'
                            }"
                            class="text-left text-xs px-2.5 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 font-medium"
                    >This Month</button>

                    <button type="button"
                            @click="selectPreset('lastMonth')"
                            :class="{
                                'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-semibold': selectedPreset === 'lastMonth',
                                'text-gray-700 dark:text-gray-300': selectedPreset !== 'lastMonth'
                            }"
                            class="text-left text-xs px-2.5 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 font-medium"
                    >Last Month</button>

                    <button type="button"
                            @click="selectPreset('thisYear')"
                            :class="{
                                'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-semibold': selectedPreset === 'thisYear',
                                'text-gray-700 dark:text-gray-300': selectedPreset !== 'thisYear'
                            }"
                            class="text-left text-xs px-2.5 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 font-medium"
                    >This Year</button>

                    <button type="button"
                            @click="selectPreset('lastYear')"
                            :class="{
                                'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-semibold': selectedPreset === 'lastYear',
                                'text-gray-700 dark:text-gray-300': selectedPreset !== 'lastYear'
                            }"
                            class="text-left text-xs px-2.5 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 font-medium"
                    >Last Year</button>
                    
                    <!-- Toggle Custom Range Calendar -->
                    <button type="button"
                            @click="if (selectedPreset === 'custom') { showCalendars = !showCalendars } else { selectedPreset = 'custom'; showCalendars = true }"
                            :class="{
                                'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-semibold': selectedPreset === 'custom',
                                'text-gray-700 dark:text-gray-300': selectedPreset !== 'custom'
                            }"
                            class="text-left text-xs px-2.5 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 font-medium flex items-center justify-between"
                    >
                        <span>Custom Range</span>
                        <svg class="h-4 w-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-90': showCalendars }" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </div>
            @endif

            <!-- Calendars Panel (Visible only when custom range is active/expanded) -->
            <div x-show="showCalendars" x-transition class="flex flex-col sm:flex-row gap-4 mt-4 md:mt-0">
                <!-- Left Calendar -->
                <div class="w-64 flex-shrink-0">
                    <div class="flex items-center justify-between mb-4">
                        <button type="button" @click="prevMonth()" class="p-1 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-zinc-800">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200" x-text="dayjs().year(currentYear).month(currentMonth).format('MMMM YYYY')"></span>
                        <div class="w-7 h-7"></div> <!-- Spacer to balance -->
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-gray-400 dark:text-gray-500 mb-2">
                        <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center">
                        <template x-for="day in leftDays" :key="day.dateString">
                            <button type="button"
                                    @click="selectDate(day.dateString)"
                                    @mouseenter="setHoverDate(day.dateString)"
                                    @mouseleave="clearHoverDate()"
                                    :class="{
                                        'w-8 h-8 flex items-center justify-center text-sm transition-all focus:outline-none': true,
                                        'rounded-lg': isSelected(day.dateString) || day.isToday,
                                        'text-gray-300 dark:text-gray-700': !day.isCurrentMonth && !isSelected(day.dateString) && !isInRange(day.dateString),
                                        'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-zinc-800': day.isCurrentMonth && !isSelected(day.dateString) && !isInRange(day.dateString),
                                        'border border-indigo-600 dark:border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold': day.isToday && !isSelected(day.dateString) && !isInRange(day.dateString),
                                        'bg-indigo-600 dark:bg-indigo-500 text-white font-semibold hover:bg-indigo-700 dark:hover:bg-indigo-600': isSelected(day.dateString),
                                        'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300': isInRange(day.dateString) && !isSelected(day.dateString)
                                    }"
                                    x-text="dayjs(day.dateString).date()"
                            ></button>
                        </template>
                    </div>
                </div>

                <!-- Right Calendar -->
                <div class="w-64 flex-shrink-0">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-7 h-7"></div> <!-- Spacer to balance -->
                        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200" x-text="dayjs().year(currentYear).month(currentMonth).add(1, 'month').format('MMMM YYYY')"></span>
                        <button type="button" @click="nextMonth()" class="p-1 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-zinc-800">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-gray-400 dark:text-gray-500 mb-2">
                        <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center">
                        <template x-for="day in rightDays" :key="day.dateString">
                            <button type="button"
                                    @click="selectDate(day.dateString)"
                                    @mouseenter="setHoverDate(day.dateString)"
                                    @mouseleave="clearHoverDate()"
                                    :class="{
                                        'w-8 h-8 flex items-center justify-center text-sm transition-all focus:outline-none': true,
                                        'rounded-lg': isSelected(day.dateString) || day.isToday,
                                        'text-gray-300 dark:text-gray-700': !day.isCurrentMonth && !isSelected(day.dateString) && !isInRange(day.dateString),
                                        'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-zinc-800': day.isCurrentMonth && !isSelected(day.dateString) && !isInRange(day.dateString),
                                        'border border-indigo-600 dark:border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold': day.isToday && !isSelected(day.dateString) && !isInRange(day.dateString),
                                        'bg-indigo-600 dark:bg-indigo-500 text-white font-semibold hover:bg-indigo-700 dark:hover:bg-indigo-600': isSelected(day.dateString),
                                        'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300': isInRange(day.dateString) && !isSelected(day.dateString)
                                    }"
                                    x-text="dayjs(day.dateString).date()"
                            ></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Panel at Bottom (Visible only when custom calendars are expanded) -->
        <div x-show="showCalendars" class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200 dark:border-zinc-800">
            <div>
                <button type="button" @click="clear()" class="text-xs text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 font-semibold focus:outline-none">
                    Clear Selection
                </button>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" @click="open = false" class="text-xs px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-zinc-800 font-semibold focus:outline-none">
                    Cancel
                </button>
                <button type="button"
                        @click="apply()"
                        :disabled="startDate && !endDate"
                        :class="{
                            'opacity-50 cursor-not-allowed': startDate && !endDate,
                            'hover:bg-indigo-700 dark:hover:bg-indigo-600': !(startDate && !endDate)
                        }"
                        class="text-xs px-3 py-1.5 rounded-lg bg-indigo-600 dark:bg-indigo-500 text-white font-semibold focus:outline-none transition-all duration-200"
                >
                    Apply
                </button>
            </div>
        </div>
    </div>
</div>
