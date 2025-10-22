import { computed, watch } from 'vue';
import { useEnvironment } from '@/composables/core/useEnvironment';

export interface ChartThemeColors {
    text: string;
    grid: string;
    tooltip: {
        background: string;
        text: string;
        border: string;
    };
}

/**
 * Chart theme utilities for dark mode support
 * Provides colors and theme detection for Chart.js components
 *
 * @returns Chart theme utilities
 *
 * @example
 * ```ts
 * const { isDarkMode, themeColors } = useChartTheme();
 *
 * const chartOptions = computed(() => ({
 *   plugins: {
 *     legend: {
 *       labels: { color: themeColors.value.text }
 *     }
 *   }
 * }));
 * ```
 */
export function useChartTheme() {
    const { onClient } = useEnvironment();

    /**
     * Detect if dark mode is active
     */
    const isDarkMode = computed(() => {
        return onClient(
            () => document.documentElement.classList.contains('dark'),
            false
        ) ?? false;
    });

    /**
     * Get theme colors for charts based on current theme
     */
    const themeColors = computed<ChartThemeColors>(() => {
        if (isDarkMode.value) {
            return {
                text: 'rgb(249, 250, 251)',      // gray-50
                grid: 'rgba(249, 250, 251, 0.1)',
                tooltip: {
                    background: 'rgb(31, 41, 55)',  // gray-800
                    text: 'rgb(249, 250, 251)',
                    border: 'rgb(75, 85, 99)',      // gray-600
                },
            };
        } else {
            return {
                text: 'rgb(17, 24, 39)',         // gray-900
                grid: 'rgba(17, 24, 39, 0.1)',
                tooltip: {
                    background: 'rgb(255, 255, 255)',
                    text: 'rgb(17, 24, 39)',
                    border: 'rgb(229, 231, 235)',  // gray-200
                },
            };
        }
    });

    /**
     * Watch for theme changes (useful for chart re-rendering)
     * @param callback Callback function called when theme changes
     * @returns Cleanup function to stop watching
     */
    function watchTheme(callback: (isDark: boolean) => void) {
        return watch(isDarkMode, (newValue) => {
            callback(newValue);
        });
    }

    return {
        isDarkMode,
        themeColors,
        watchTheme,
    };
}
