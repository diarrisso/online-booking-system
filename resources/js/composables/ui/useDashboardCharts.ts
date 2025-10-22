import { computed, type ComputedRef } from 'vue';
import { useI18n } from 'vue-i18n';

interface AppointmentByDay {
    date: string;
    count: number;
}

interface RevenueByMonth {
    month: string;
    revenue: string | number;
    pending: string | number;
}

interface ChartLabelsAndData {
    labels: string[];
    data: number[];
}

interface RevenueChartData {
    labels: string[];
    revenue: number[];
    pending: number[];
}

interface DashboardChartsData {
    appointmentsByDay?: AppointmentByDay[];
    revenueByMonth?: RevenueByMonth[];
    appointmentsByStatus?: Record<string, number>;
}

interface DashboardChartsReturn {
    appointmentChartData: ComputedRef<ChartLabelsAndData>;
    revenueChartData: ComputedRef<RevenueChartData>;
    statusChartData: ComputedRef<ChartLabelsAndData>;
}

/**
 * Composable for dashboard chart data preparation
 *
 * Extracts chart data preparation logic from Dashboard.vue
 * Handles appointments over time, revenue trends, and status distribution
 *
 * @param data - Raw data from backend props
 * @returns Computed chart data formatted for Chart.js
 *
 * @example
 * ```ts
 * const { appointmentChartData, revenueChartData, statusChartData } = useDashboardCharts({
 *   appointmentsByDay: props.appointmentsByDay,
 *   revenueByMonth: props.revenueByMonth,
 *   appointmentsByStatus: props.appointmentsByStatus
 * });
 * ```
 */
export function useDashboardCharts(data: DashboardChartsData): DashboardChartsReturn {
    const { t } = useI18n();

    /**
     * Prepare appointment chart data (last 30 days)
     * Formats dates in French locale: "Jan 15", "Fév 20"
     */
    const appointmentChartData = computed<ChartLabelsAndData>(() => {
        if (!data.appointmentsByDay || data.appointmentsByDay.length === 0) {
            return { labels: [], data: [] };
        }

        const labels = data.appointmentsByDay.map((item) => {
            const date = new Date(item.date);
            return date.toLocaleDateString('fr-FR', {
                month: 'short',
                day: 'numeric'
            });
        });

        const chartData = data.appointmentsByDay.map((item) => item.count);

        return { labels, data: chartData };
    });

    /**
     * Prepare revenue chart data (last 12 months)
     * Shows both total revenue and pending payments per month
     */
    const revenueChartData = computed<RevenueChartData>(() => {
        if (!data.revenueByMonth || data.revenueByMonth.length === 0) {
            return { labels: [], revenue: [], pending: [] };
        }

        const labels = data.revenueByMonth
            .map((item) => {
                if (!item.month) return '';

                const [year, month] = item.month.split('-');
                return new Date(parseInt(year), parseInt(month) - 1).toLocaleDateString('fr-FR', {
                    month: 'short',
                    year: 'numeric'
                });
            })
            .filter((label) => label !== '');

        const revenue = data.revenueByMonth.map((item) => parseFloat(String(item.revenue)) || 0);
        const pending = data.revenueByMonth.map((item) => parseFloat(String(item.pending)) || 0);

        return { labels, revenue, pending };
    });

    /**
     * Prepare status distribution chart data
     * Translates status keys using i18n
     */
    const statusChartData = computed<ChartLabelsAndData>(() => {
        if (!data.appointmentsByStatus || Object.keys(data.appointmentsByStatus).length === 0) {
            return { labels: [], data: [] };
        }

        const labels = Object.keys(data.appointmentsByStatus).map((key) =>
            t(`ui.appointment_status.${key}`)
        );

        const chartData = Object.values(data.appointmentsByStatus);

        return { labels, data: chartData };
    });

    return {
        appointmentChartData,
        revenueChartData,
        statusChartData,
    };
}
