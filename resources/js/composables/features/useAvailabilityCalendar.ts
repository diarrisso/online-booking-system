import { computed, type Ref } from 'vue';

export interface TimeSlot {
    id: string | number;
    time: string;
    doctor: string;
    date: string;
}

export interface DayAvailability {
    date: string;
    count: number;
    slots: TimeSlot[];
    hasSlots: boolean;
}

export interface AvailabilityCalendarOptions {
    minDate?: Date;
    maxDate?: Date;
    daysToShow?: number;
}

/**
 * Composable for managing appointment availability calendar
 * Provides intelligent date suggestions and availability tracking
 *
 * @param slots Available time slots
 * @param options Calendar options
 * @returns Calendar utilities
 *
 * @example
 * ```ts
 * const { availableDays, nextAvailableDates, getAvailabilityForDate } =
 *   useAvailabilityCalendar(timeSlots);
 * ```
 */
export function useAvailabilityCalendar(slots: Ref<TimeSlot[]>, options: AvailabilityCalendarOptions = {}) {
    const {
        minDate = new Date(),
        maxDate = new Date(Date.now() + 90 * 24 * 60 * 60 * 1000), // 90 days
        daysToShow = 30,
    } = options;

    /**
     * Get all days with availability data
     */
    const availableDays = computed<DayAvailability[]>(() => {
        const daysMap = new Map<string, DayAvailability>();

        // Initialize all days in range
        const start = new Date(minDate);
        start.setHours(0, 0, 0, 0);

        for (let i = 0; i < daysToShow; i++) {
            const date = new Date(start);
            date.setDate(date.getDate() + i);

            if (date > maxDate) break;

            const dateStr = formatDate(date);
            daysMap.set(dateStr, {
                date: dateStr,
                count: 0,
                slots: [],
                hasSlots: false,
            });
        }

        // Fill with actual slots
        slots.value.forEach((slot) => {
            const existing = daysMap.get(slot.date);
            if (existing) {
                existing.slots.push(slot);
                existing.count = existing.slots.length;
                existing.hasSlots = true;
            }
        });

        return Array.from(daysMap.values());
    });

    /**
     * Get next N available dates
     */
    const nextAvailableDates = computed(() => {
        return availableDays.value
            .filter((day) => day.hasSlots)
            .slice(0, 5)
            .map((day) => ({
                date: day.date,
                count: day.count,
                label: formatDateLabel(day.date),
            }));
    });

    /**
     * Get availability for a specific date
     */
    function getAvailabilityForDate(date: string): DayAvailability | null {
        return availableDays.value.find((day) => day.date === date) || null;
    }

    /**
     * Check if a date has availability
     */
    function hasAvailability(date: string): boolean {
        const day = getAvailabilityForDate(date);
        return day?.hasSlots || false;
    }

    /**
     * Get slots count for a date
     */
    function getSlotsCount(date: string): number {
        const day = getAvailabilityForDate(date);
        return day?.count || 0;
    }

    /**
     * Get dates grouped by week
     */
    const weeklyAvailability = computed(() => {
        const weeks: DayAvailability[][] = [];
        let currentWeek: DayAvailability[] = [];

        availableDays.value.forEach((day, index) => {
            const date = new Date(day.date);
            const dayOfWeek = date.getDay();

            // Start new week on Monday (1)
            if (dayOfWeek === 1 && currentWeek.length > 0) {
                weeks.push(currentWeek);
                currentWeek = [];
            }

            currentWeek.push(day);

            // Last day - push remaining week
            if (index === availableDays.value.length - 1 && currentWeek.length > 0) {
                weeks.push(currentWeek);
            }
        });

        return weeks;
    });

    /**
     * Filter slots by time period
     */
    function filterSlotsByPeriod(slots: TimeSlot[], period: 'morning' | 'afternoon' | 'evening'): TimeSlot[] {
        return slots.filter((slot) => {
            const hour = parseInt(slot.time.split(':')[0]);

            switch (period) {
                case 'morning':
                    return hour >= 6 && hour < 12;
                case 'afternoon':
                    return hour >= 12 && hour < 17;
                case 'evening':
                    return hour >= 17 && hour < 22;
                default:
                    return true;
            }
        });
    }

    /**
     * Get availability by time period for a date
     */
    function getAvailabilityByPeriod(date: string) {
        const day = getAvailabilityForDate(date);
        if (!day) return null;

        return {
            morning: {
                count: filterSlotsByPeriod(day.slots, 'morning').length,
                hasSlots: filterSlotsByPeriod(day.slots, 'morning').length > 0,
            },
            afternoon: {
                count: filterSlotsByPeriod(day.slots, 'afternoon').length,
                hasSlots: filterSlotsByPeriod(day.slots, 'afternoon').length > 0,
            },
            evening: {
                count: filterSlotsByPeriod(day.slots, 'evening').length,
                hasSlots: filterSlotsByPeriod(day.slots, 'evening').length > 0,
            },
        };
    }

    return {
        availableDays,
        nextAvailableDates,
        weeklyAvailability,
        getAvailabilityForDate,
        hasAvailability,
        getSlotsCount,
        filterSlotsByPeriod,
        getAvailabilityByPeriod,
    };
}

/**
 * Format date to YYYY-MM-DD
 */
function formatDate(date: Date): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

/**
 * Format date for display (e.g., "Tomorrow", "Mon 15 Jan")
 */
function formatDateLabel(dateStr: string): string {
    const date = new Date(dateStr);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);

    const diffTime = date.getTime() - today.getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays === 0) return 'Heute';
    if (diffDays === 1) return 'Morgen';
    if (diffDays === 2) return 'Übermorgen';

    return date.toLocaleDateString('de-DE', {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
    });
}
