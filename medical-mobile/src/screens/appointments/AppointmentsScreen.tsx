import React, { useState } from 'react';
import {
  View,
  Text,
  FlatList,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  RefreshControl,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useQuery } from '@tanstack/react-query';
import { useTranslation } from 'react-i18next';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { appointmentService } from '../../services/appointmentService';
import { Appointment } from '../../types/api.types';
import { QUERY_KEYS } from '../../constants/config';

type AppointmentsScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'Appointments'
>;

interface Props {
  navigation: AppointmentsScreenNavigationProp;
}

export default function AppointmentsScreen({ navigation }: Props) {
  const { t, i18n } = useTranslation();
  const [filter, setFilter] = useState<'upcoming' | 'past'>('upcoming');

  const { data, isLoading, refetch, isRefetching } = useQuery({
    queryKey: [QUERY_KEYS.APPOINTMENTS, filter],
    queryFn: () => appointmentService.getAppointments({ filter }),
  });

  const appointments = data?.data?.data || [];

  const statusColors: Record<string, string> = {
    pending: '#f59e0b',
    confirmed: '#3b82f6',
    completed: '#10b981',
    cancelled: '#ef4444',
    checked_in: '#8b5cf6',
    in_consultation: '#06b6d4',
  };

  const renderAppointment = ({ item }: { item: Appointment }) => {
    // Get translated status label
    const getStatusLabel = (status: string): string => {
      const statusKey = `appointments.status.${status}`;
      return t(statusKey);
    };

    // Format date according to locale
    const formatDate = (dateString: string): string => {
      const date = new Date(dateString);
      const locale = i18n.language;

      return date.toLocaleDateString(locale, {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
      });
    };

    return (
      <TouchableOpacity
        style={styles.appointmentCard}
        onPress={() =>
          navigation.navigate('AppointmentDetail', { appointmentId: item.id })
        }
      >
        <View style={styles.appointmentHeader}>
          <Text style={styles.appointmentDate}>
            {formatDate(item.appointment_date)}
          </Text>
          <View
            style={[
              styles.statusBadge,
              { backgroundColor: statusColors[item.status] || '#6b7280' },
            ]}
          >
            <Text style={styles.statusText}>
              {getStatusLabel(item.status)}
            </Text>
          </View>
        </View>

        <Text style={styles.appointmentTime}>{item.appointment_time}</Text>

        {item.doctor?.user && (
          <Text style={styles.doctorName}>
            Dr. {item.doctor.first_name} {item.doctor.last_name}
          </Text>
        )}

        {item.reason && <Text style={styles.reason}>{item.reason}</Text>}
      </TouchableOpacity>
    );
  };

  return (
    <View style={styles.container}>
      {/* Filters */}
      <View style={styles.filterContainer}>
        <TouchableOpacity
          style={[styles.filterButton, filter === 'upcoming' && styles.filterButtonActive]}
          onPress={() => setFilter('upcoming')}
        >
          <Text
            style={[styles.filterText, filter === 'upcoming' && styles.filterTextActive]}
          >
            {t('appointments.upcoming')}
          </Text>
        </TouchableOpacity>
        <TouchableOpacity
          style={[styles.filterButton, filter === 'past' && styles.filterButtonActive]}
          onPress={() => setFilter('past')}
        >
          <Text style={[styles.filterText, filter === 'past' && styles.filterTextActive]}>
            {t('appointments.past')}
          </Text>
        </TouchableOpacity>
      </View>

      {/* New Appointment Button */}
      <View style={styles.newAppointmentContainer}>
        <TouchableOpacity
          style={styles.newAppointmentButton}
          onPress={() => navigation.navigate('BookAppointment')}
        >
          <Text style={styles.newAppointmentIcon}>➕</Text>
          <Text style={styles.newAppointmentText}>{t('appointments.bookAppointment')}</Text>
        </TouchableOpacity>
      </View>

      {isLoading ? (
        <View style={styles.centerContainer}>
          <ActivityIndicator size="large" color="#3b82f6" />
        </View>
      ) : appointments.length === 0 ? (
        <View style={styles.centerContainer}>
          <Text style={styles.emptyText}>
            {filter === 'upcoming'
              ? t('appointments.noUpcoming')
              : t('appointments.noPast')}
          </Text>
        </View>
      ) : (
        <FlatList
          data={appointments}
          renderItem={renderAppointment}
          keyExtractor={(item) => item.id.toString()}
          contentContainerStyle={styles.listContent}
          refreshControl={
            <RefreshControl refreshing={isRefetching} onRefresh={refetch} />
          }
        />
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  filterContainer: {
    flexDirection: 'row',
    padding: 16,
    gap: 12,
    backgroundColor: '#fff',
    borderBottomWidth: 1,
    borderBottomColor: '#e5e7eb',
  },
  filterButton: {
    flex: 1,
    paddingVertical: 12,
    paddingHorizontal: 16,
    borderRadius: 8,
    backgroundColor: '#f3f4f6',
    alignItems: 'center',
  },
  filterButtonActive: {
    backgroundColor: '#3b82f6',
  },
  filterText: {
    fontSize: 14,
    fontWeight: '600',
    color: '#6b7280',
  },
  filterTextActive: {
    color: '#fff',
  },
  newAppointmentContainer: {
    padding: 16,
    paddingTop: 12,
    paddingBottom: 12,
    backgroundColor: '#fff',
    borderBottomWidth: 1,
    borderBottomColor: '#e5e7eb',
  },
  newAppointmentButton: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: '#10b981',
    borderRadius: 12,
    padding: 14,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  newAppointmentIcon: {
    fontSize: 18,
    marginRight: 8,
  },
  newAppointmentText: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#fff',
  },
  centerContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
  emptyText: {
    fontSize: 16,
    color: '#6b7280',
  },
  listContent: {
    padding: 16,
    gap: 12,
  },
  appointmentCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 2,
  },
  appointmentHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  appointmentDate: {
    fontSize: 16,
    fontWeight: '600',
    color: '#111827',
    flex: 1,
    textTransform: 'capitalize',
  },
  statusBadge: {
    paddingHorizontal: 12,
    paddingVertical: 4,
    borderRadius: 12,
  },
  statusText: {
    fontSize: 12,
    fontWeight: '600',
    color: '#fff',
  },
  appointmentTime: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#3b82f6',
    marginBottom: 8,
  },
  doctorName: {
    fontSize: 14,
    fontWeight: '500',
    color: '#374151',
    marginBottom: 4,
  },
  reason: {
    fontSize: 14,
    color: '#6b7280',
    marginTop: 4,
  },
});
