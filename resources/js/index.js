import dayjs from 'dayjs';
import { computePosition, shift, flip, offset, autoUpdate } from '@floating-ui/dom';

// Attach dependencies to window for global access if needed
window.dayjs = dayjs;
window.FloatingUIDOM = { computePosition, shift, flip, offset, autoUpdate };

// Helper to generate a 42-day grid for calendar views (6 rows of 7 days)
function generateCalendarDays(year, month) {
    const startOfMonth = dayjs().year(year).month(month).startOf('month');
    const endOfMonth = startOfMonth.endOf('month');
    const startWeekday = startOfMonth.day(); // 0 is Sunday
    
    const days = [];
    
    // Previous month padding
    for (let i = startWeekday - 1; i >= 0; i--) {
        const d = startOfMonth.subtract(i + 1, 'day');
        days.push({
            date: d,
            isCurrentMonth: false,
            isToday: d.isSame(dayjs(), 'day'),
            dateString: d.format('YYYY-MM-DD')
        });
    }
    
    // Current month days
    const daysCount = startOfMonth.daysInMonth();
    for (let i = 0; i < daysCount; i++) {
        const d = startOfMonth.add(i, 'day');
        days.push({
            date: d,
            isCurrentMonth: true,
            isToday: d.isSame(dayjs(), 'day'),
            dateString: d.format('YYYY-MM-DD')
        });
    }
    
    // Next month padding to reach 42 items
    const remaining = 42 - days.length;
    for (let i = 0; i < remaining; i++) {
        const d = endOfMonth.add(i + 1, 'day');
        days.push({
            date: d,
            isCurrentMonth: false,
            isToday: d.isSame(dayjs(), 'day'),
            dateString: d.format('YYYY-MM-DD')
        });
    }
    
    return days;
}

document.addEventListener('alpine:init', () => {
    // Single Date Picker Component
    Alpine.data('datePicker', (config) => ({
        open: false,
        value: config.value || '',
        displayText: '',
        currentYear: null,
        currentMonth: null,
        days: [],
        cleanup: null,

        init() {
            const initialDate = this.value ? dayjs(this.value) : dayjs();
            this.currentYear = initialDate.year();
            this.currentMonth = initialDate.month();
            this.updateDays();
            this.updateDisplayText();

            this.$watch('value', (val) => {
                this.updateDisplayText();
                this.$el.dispatchEvent(new CustomEvent('change', { bubbles: true, detail: val }));
            });

            this.$watch('open', (val) => {
                if (val) {
                    this.$nextTick(() => this.setupPositioning());
                } else {
                    if (this.cleanup) {
                        this.cleanup();
                        this.cleanup = null;
                    }
                }
            });
        },

        updateDays() {
            this.days = generateCalendarDays(this.currentYear, this.currentMonth);
        },

        prevMonth() {
            if (this.currentMonth === 0) {
                this.currentMonth = 11;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
            this.updateDays();
        },

        nextMonth() {
            if (this.currentMonth === 11) {
                this.currentMonth = 0;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
            this.updateDays();
        },

        selectDate(dateString) {
            const d = dayjs(dateString);
            if (d.isValid()) {
                this.value = d.format(config.format || 'YYYY-MM-DD');
            }
            this.open = false;
        },

        isSelected(dateString) {
            if (!this.value) return false;
            return dayjs(this.value, config.format).format('YYYY-MM-DD') === dateString;
        },

        clear() {
            this.value = '';
            this.displayText = '';
            this.open = false;
        },

        updateDisplayText() {
            if (!this.value) {
                this.displayText = '';
                return;
            }
            const d = dayjs(this.value);
            if (d.isValid()) {
                this.displayText = d.format(config.displayFormat || 'YYYY-MM-DD');
            } else {
                this.displayText = this.value;
            }
        },

        setupPositioning() {
            const input = this.$refs.input;
            const dropdown = this.$refs.dropdown;
            if (!input || !dropdown) return;

            const { computePosition, shift, flip, offset, autoUpdate } = FloatingUIDOM;
            
            dropdown.style.position = 'fixed';
            
            this.cleanup = autoUpdate(input, dropdown, () => {
                computePosition(input, dropdown, {
                    strategy: 'fixed',
                    placement: 'bottom-start',
                    middleware: [
                        offset(6),
                        flip(),
                        shift({ padding: 8, crossAxis: true })
                    ]
                }).then(({ x, y }) => {
                    Object.assign(dropdown.style, {
                        left: `${x}px`,
                        top: `${y}px`,
                        visibility: 'visible'
                    });
                });
            });
        }
    }));

    // Date Time Picker Component
    Alpine.data('datetimePicker', (config) => ({
        open: false,
        value: config.value || '',
        displayText: '',
        currentYear: null,
        currentMonth: null,
        selectedHour: '12',
        selectedMinute: '00',
        days: [],
        cleanup: null,

        init() {
            const initialDate = this.value ? dayjs(this.value, config.format) : dayjs();
            this.currentYear = initialDate.year();
            this.currentMonth = initialDate.month();
            
            if (this.value) {
                const d = dayjs(this.value, config.format);
                if (d.isValid()) {
                    this.selectedHour = d.format('HH');
                    this.selectedMinute = d.format('mm');
                }
            }
            
            this.updateDays();
            this.updateDisplayText();

            this.$watch('value', (val) => {
                console.log('[value watcher]', val);
                this.updateDisplayText();
                this.$el.dispatchEvent(new CustomEvent('change', { bubbles: true, detail: val }));
            });

            this.$watch('open', (val) => {
                if (val) {
                    this.$nextTick(() => this.setupPositioning());
                } else {
                    if (this.cleanup) {
                        this.cleanup();
                        this.cleanup = null;
                    }
                }
            });
        },

        updateDays() {
            this.days = generateCalendarDays(this.currentYear, this.currentMonth);
        },

        prevMonth() {
            if (this.currentMonth === 0) {
                this.currentMonth = 11;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
            this.updateDays();
        },

        nextMonth() {
            if (this.currentMonth === 11) {
                this.currentMonth = 0;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
            this.updateDays();
        },

        selectDate(dateString) {
            console.log('[selectDate] start', { dateString, selectedHour: this.selectedHour, selectedMinute: this.selectedMinute });
            const newD = dayjs(`${dateString} ${this.selectedHour}:${this.selectedMinute}`);
            if (newD.isValid()) {
                this.value = newD.format(config.format || 'YYYY-MM-DD HH:mm:ss');
            }
            console.log('[selectDate] end', { value: this.value });
        },

        updateTime() {
            console.log('[updateTime] start', {
                value: this.value,
                selectedHour: this.selectedHour,
                selectedMinute: this.selectedMinute
            });
            const h = parseInt(this.selectedHour);
            const m = parseInt(this.selectedMinute);
            if (isNaN(h) || isNaN(m)) {
                console.log('[updateTime] early return due to NaN', { h, m });
                return;
            }
            if (!this.value) {
                const todayStr = dayjs().format('YYYY-MM-DD');
                const newD = dayjs(`${todayStr} ${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`);
                console.log('[updateTime] no value path', { todayStr, newDStr: newD.format(config.format || 'YYYY-MM-DD HH:mm:ss'), isValid: newD.isValid() });
                if (newD.isValid()) {
                    this.value = newD.format(config.format || 'YYYY-MM-DD HH:mm:ss');
                }
            } else {
                const currentD = dayjs(this.value, config.format);
                const newD = currentD.hour(h).minute(m);
                console.log('[updateTime] has value path', { currentDStr: currentD.format(config.format || 'YYYY-MM-DD HH:mm:ss'), newDStr: newD.format(config.format || 'YYYY-MM-DD HH:mm:ss'), isValid: newD.isValid() });
                if (newD.isValid()) {
                    this.value = newD.format(config.format || 'YYYY-MM-DD HH:mm:ss');
                }
            }
            console.log('[updateTime] end', { value: this.value });
        },

        isSelected(dateString) {
            if (!this.value) return false;
            return dayjs(this.value, config.format).format('YYYY-MM-DD') === dateString;
        },

        clear() {
            this.value = '';
            this.displayText = '';
            this.open = false;
        },

        updateDisplayText() {
            if (!this.value) {
                this.displayText = '';
                return;
            }
            const d = dayjs(this.value);
            if (d.isValid()) {
                this.displayText = d.format(config.displayFormat || 'YYYY-MM-DD HH:mm');
            } else {
                this.displayText = this.value;
            }
        },

        setupPositioning() {
            const input = this.$refs.input;
            const dropdown = this.$refs.dropdown;
            if (!input || !dropdown) return;

            const { computePosition, shift, flip, offset, autoUpdate } = FloatingUIDOM;
            
            dropdown.style.position = 'fixed';
            
            this.cleanup = autoUpdate(input, dropdown, () => {
                computePosition(input, dropdown, {
                    strategy: 'fixed',
                    placement: 'bottom-start',
                    middleware: [
                        offset(6),
                        flip(),
                        shift({ padding: 8, crossAxis: true })
                    ]
                }).then(({ x, y }) => {
                    Object.assign(dropdown.style, {
                        left: `${x}px`,
                        top: `${y}px`,
                        visibility: 'visible'
                    });
                });
            });
        }
    }));

    // Date Range Picker Component
    Alpine.data('dateRangePicker', (config) => ({
        open: false,
        value: config.value || '',
        startDate: '',
        endDate: '',
        hoverDate: '',
        displayText: '',
        currentYear: null,
        currentMonth: null,
        leftDays: [],
        rightDays: [],
        selectedPreset: '',
        showCalendars: false,
        savedStartDate: '',
        savedEndDate: '',
        cleanup: null,

        init() {
            if (this.value) {
                const parts = this.value.split(' to ');
                if (parts.length === 2) {
                    this.startDate = parts[0];
                    this.endDate = parts[1];
                } else if (parts.length === 1 && parts[0]) {
                    this.startDate = parts[0];
                }
            }

            this.savedStartDate = this.startDate;
            this.savedEndDate = this.endDate;

            const initialDate = this.startDate ? dayjs(this.startDate) : dayjs();
            this.currentYear = initialDate.year();
            this.currentMonth = initialDate.month();
            
            // Detect active preset and set calendar visibility
            this.selectedPreset = this.detectActivePreset();
            this.showCalendars = (this.selectedPreset === 'custom');

            this.updateCalendars();
            this.updateDisplayText();

            this.$watch('startDate', () => this.updateValue());
            this.$watch('endDate', () => this.updateValue());

            this.$watch('value', (val) => {
                this.updateDisplayText();
                this.$el.dispatchEvent(new CustomEvent('change', { bubbles: true, detail: val }));
            });

            this.$watch('open', (val) => {
                if (val) {
                    // Save applied state when opening
                    this.savedStartDate = this.startDate;
                    this.savedEndDate = this.endDate;

                    this.selectedPreset = this.detectActivePreset();
                    this.showCalendars = (this.selectedPreset === 'custom');
                    this.$nextTick(() => this.setupPositioning());
                } else {
                    // Revert if closing in an incomplete state
                    if (this.startDate && !this.endDate) {
                        this.startDate = this.savedStartDate;
                        this.endDate = this.savedEndDate;
                    }

                    // Reset showCalendars immediately when closing to prevent flicker on next open
                    const activePreset = this.detectActivePreset();
                    this.showCalendars = (activePreset === 'custom');
                    
                    if (this.cleanup) {
                        this.cleanup();
                        this.cleanup = null;
                    }
                }
            });
        },

        detectActivePreset() {
            if (!this.value) return '';
            
            const today = dayjs().startOf('day');
            const parts = this.value.split(' to ');
            if (parts.length !== 2) return 'custom';
            
            const start = dayjs(parts[0]).startOf('day');
            const end = dayjs(parts[1]).startOf('day');
            
            const match = (s, e) => start.isSame(s, 'day') && end.isSame(e, 'day');
            
            if (match(today, today)) return 'today';
            if (match(today.subtract(1, 'day'), today.subtract(1, 'day'))) return 'yesterday';
            if (match(today.subtract(6, 'day'), today)) return 'last7';
            if (match(today.subtract(29, 'day'), today)) return 'last30';
            if (match(today.startOf('month'), today.endOf('month'))) return 'thisMonth';
            if (match(today.subtract(1, 'month').startOf('month'), today.subtract(1, 'month').endOf('month'))) return 'lastMonth';
            if (match(today.startOf('year'), today.endOf('year'))) return 'thisYear';
            if (match(today.subtract(1, 'year').startOf('year'), today.subtract(1, 'year').endOf('year'))) return 'lastYear';
            
            return 'custom';
        },

        updateCalendars() {
            this.leftDays = generateCalendarDays(this.currentYear, this.currentMonth);
            
            let rightMonth = this.currentMonth + 1;
            let rightYear = this.currentYear;
            if (rightMonth > 11) {
                rightMonth = 0;
                rightYear++;
            }
            this.rightDays = generateCalendarDays(rightYear, rightMonth);
        },

        prevMonth() {
            if (this.currentMonth === 0) {
                this.currentMonth = 11;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
            this.updateCalendars();
        },

        nextMonth() {
            if (this.currentMonth === 11) {
                this.currentMonth = 0;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
            this.updateCalendars();
        },

        selectDate(dateString) {
            this.selectedPreset = 'custom';
            if (!this.startDate || (this.startDate && this.endDate)) {
                this.startDate = dateString;
                this.endDate = '';
            } else {
                const start = dayjs(this.startDate);
                const click = dayjs(dateString);
                
                if (click.isBefore(start, 'day')) {
                    this.startDate = dateString;
                } else {
                    this.endDate = dateString;
                }
            }
        },

        setHoverDate(dateString) {
            if (this.startDate && !this.endDate) {
                this.hoverDate = dateString;
            }
        },

        clearHoverDate() {
            this.hoverDate = '';
        },

        isSelected(dateString) {
            return this.startDate === dateString || this.endDate === dateString;
        },

        isInRange(dateString) {
            if (!this.startDate) return false;
            
            const current = dayjs(dateString);
            const start = dayjs(this.startDate);
            
            if (this.endDate) {
                const end = dayjs(this.endDate);
                return current.isAfter(start, 'day') && current.isBefore(end, 'day');
            }
            
            if (this.hoverDate) {
                const hover = dayjs(this.hoverDate);
                if (hover.isAfter(start, 'day')) {
                    return current.isAfter(start, 'day') && current.isBefore(hover, 'day');
                }
            }
            
            return false;
        },

        selectPreset(preset) {
            const today = dayjs();
            let start, end;

            switch (preset) {
                case 'today':
                    start = today;
                    end = today;
                    break;
                case 'yesterday':
                    start = today.subtract(1, 'day');
                    end = today.subtract(1, 'day');
                    break;
                case 'last7':
                    start = today.subtract(6, 'day');
                    end = today;
                    break;
                case 'last30':
                    start = today.subtract(29, 'day');
                    end = today;
                    break;
                case 'thisMonth':
                    start = today.startOf('month');
                    end = today.endOf('month');
                    break;
                case 'lastMonth':
                    start = today.subtract(1, 'month').startOf('month');
                    end = today.subtract(1, 'month').endOf('month');
                    break;
                case 'thisYear':
                    start = today.startOf('year');
                    end = today.endOf('year');
                    break;
                case 'lastYear':
                    start = today.subtract(1, 'year').startOf('year');
                    end = today.subtract(1, 'year').endOf('year');
                    break;
            }

            if (start && end) {
                this.startDate = start.format('YYYY-MM-DD');
                this.endDate = end.format('YYYY-MM-DD');
                this.savedStartDate = this.startDate;
                this.savedEndDate = this.endDate;
                this.currentYear = start.year();
                this.currentMonth = start.month();
                this.updateCalendars();
                this.selectedPreset = preset;
                this.showCalendars = false;
                this.open = false;
            }
        },

        updateValue() {
            if (this.startDate && this.endDate) {
                this.value = `${this.startDate} to ${this.endDate}`;
            } else if (this.startDate) {
                this.value = `${this.startDate}`;
            } else {
                this.value = '';
            }
        },

        updateDisplayText() {
            if (!this.startDate) {
                this.displayText = '';
                return;
            }
            
            const start = dayjs(this.startDate);
            const formatStr = config.displayFormat || 'YYYY-MM-DD';
            
            if (this.endDate) {
                const end = dayjs(this.endDate);
                this.displayText = `${start.format(formatStr)} - ${end.format(formatStr)}`;
            } else {
                this.displayText = `${start.format(formatStr)} - ...`;
            }
        },

        clear() {
            this.startDate = '';
            this.endDate = '';
            this.savedStartDate = '';
            this.savedEndDate = '';
            this.value = '';
            this.displayText = '';
            this.selectedPreset = '';
            this.showCalendars = false;
            this.open = false;
        },

        apply() {
            if (this.startDate && !this.endDate) {
                return; // Block applying incomplete range
            }
            this.savedStartDate = this.startDate;
            this.savedEndDate = this.endDate;
            this.open = false;
        },

        setupPositioning() {
            const input = this.$refs.input;
            const dropdown = this.$refs.dropdown;
            if (!input || !dropdown) return;

            const { computePosition, shift, flip, offset, autoUpdate } = FloatingUIDOM;
            
            dropdown.style.position = 'fixed';
            
            this.cleanup = autoUpdate(input, dropdown, () => {
                computePosition(input, dropdown, {
                    strategy: 'fixed',
                    placement: 'bottom-start',
                    middleware: [
                        offset(6),
                        flip(),
                        shift({ padding: 8, crossAxis: true })
                    ]
                }).then(({ x, y }) => {
                    Object.assign(dropdown.style, {
                        left: `${x}px`,
                        top: `${y}px`,
                        visibility: 'visible'
                    });
                });
            });
        }
    }));
});
