import { computed } from 'vue';

/**
 * Supported entity types for status badges
 */
export type StatusType = 'appointment' | 'invoice' | 'prescription' | 'certificate' | 'hospitalization' | 'room' | 'staff' | 'payment';

/**
 * Centralized status color mapping for consistent badge styling across the application
 * Uses Tailwind CSS classes with dark mode support
 */
const STATUS_COLORS = {
    // Appointment statuses
    'appointment.pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    'appointment.confirmed': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    'appointment.completed': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'appointment.cancelled': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    'appointment.no_show': 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',

    // Invoice statuses
    'invoice.draft': 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    'invoice.pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    'invoice.paid': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'invoice.partial': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    'invoice.partially_paid': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    'invoice.overdue': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    'invoice.cancelled': 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    'invoice.refunded': 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',

    // Prescription statuses
    'prescription.active': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'prescription.pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    'prescription.dispensed': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    'prescription.cancelled': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    'prescription.expired': 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',

    // Medical Certificate statuses
    'certificate.active': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'certificate.pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    'certificate.issued': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    'certificate.expired': 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    'certificate.amended': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    'certificate.cancelled': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    'certificate.revoked': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',

    // Hospitalization statuses
    'hospitalization.admitted': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    'hospitalization.in_care': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'hospitalization.discharge_pending': 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
    'hospitalization.discharged': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    'hospitalization.transferred': 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
    'hospitalization.cancelled': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',

    // Room statuses
    'room.available': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'room.occupied': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    'room.cleaning': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    'room.maintenance': 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
    'room.out_of_service': 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    'room.reserved': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',

    // Staff statuses
    'staff.active': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'staff.inactive': 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
    'staff.on_leave': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    'staff.suspended': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',

    // Payment statuses
    'payment.pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    'payment.completed': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'payment.failed': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    'payment.refunded': 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
} as const;

/**
 * Default color for unknown statuses
 */
const DEFAULT_COLOR = 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';

/**
 * Composable for getting consistent status badge colors
 *
 * @param type - The entity type (appointment, invoice, prescription, etc.)
 * @param status - The status value
 * @returns Object with statusColor computed property
 *
 * @example
 * ```vue
 * <script setup>
 * import { useStatusBadge } from '@/composables/ui/useStatusBadge';
 *
 * const { statusColor } = useStatusBadge('appointment', 'confirmed');
 * </script>
 *
 * <template>
 *   <Badge :class="statusColor">Confirmed</Badge>
 * </template>
 * ```
 */
export function useStatusBadge(type: StatusType, status: string) {
    const statusColor = computed(() => {
        const key = `${type}.${status}` as keyof typeof STATUS_COLORS;
        return STATUS_COLORS[key] || DEFAULT_COLOR;
    });

    return {
        statusColor,
    };
}

/**
 * Get status color for a specific type and status (non-reactive)
 * Useful for one-time color lookups
 *
 * @param type - The entity type
 * @param status - The status value
 * @returns Tailwind CSS classes string
 */
export function getStatusColor(type: StatusType, status: string): string {
    const key = `${type}.${status}` as keyof typeof STATUS_COLORS;
    return STATUS_COLORS[key] || DEFAULT_COLOR;
}
