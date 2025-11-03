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
import { format } from 'date-fns';
import { fr } from 'date-fns/locale';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { apiClient } from '../../services/apiClient';
import { Appointment, ApiResponse } from '../../types/api.types';
import { QUERY_KEYS } from '../../constants/config';

type DoctorAgendaScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'DoctorAgenda'
>;

interface Props {
  navigation: DoctorAgendaScreenNavigationProp;
}

/**
 * Fetch doctor's agenda for a specific date
 */
const fetchDoctorAgenda = async (date: string): Promise<Appointment[]> => {
  const { data } = await apiClient.get<ApiResponse<{ appointments: Appointment[] }>>(
    '/doctor/agenda',
    { params: { date } }
  );
  return data.data?.appointments || [];
};

export default function DoctorAgendaScreen({ navigation }: Props) {
  const [selectedDate, setSelectedDate] = useState(format(new Date(), 'yyyy-MM-dd'));

  const { data, isLoading, refetch, isRefetching } = useQuery({
    queryKey: [QUERY_KEYS.APPOINTMENTS, 'doctor-agenda', selectedDate],
    queryFn: () => fetchDoctorAgenda(selectedDate),
  });

  const appointments = data || [];

  const statusColors: Record<string, string> = {
    pending: '#f59e0b',
    confirmed: '#3b82f6',
    completed: '#10b981',
    cancelled: '#ef4444',
    checked_in: '#8b5cf6',
    in_consultation: '#06b6d4',
  };

  const statusLabels: Record<string, string> = {
    pending: 'En attente',
    confirmed: 'Confirmé',
    completed: 'Terminé',
    cancelled: 'Annulé',
    checked_in: 'Arrivé',
    in_consultation: 'En consultation',
  };

  const changeDate = (days: number) => {
    const currentDate = new Date(selectedDate);
    currentDate.setDate(currentDate.getDate() + days);
    setSelectedDate(format(currentDate, 'yyyy-MM-dd'));
  };

  const renderAppointment = ({ item, index }: { item: Appointment; index: number }) => {
    return (
      <TouchableOpacity
        style={[
          styles.appointmentCard,
          item.status === 'in_consultation' && styles.currentAppointment,
        ]}
        onPress={() => navigation.navigate('AppointmentDetail', { appointmentId: item.id })}
      >
        <View style={styles.appointmentHeader}>
          <Text style={styles.appointmentTime}>{item.appointment_time}</Text>
          <View
            style={[
              styles.statusBadge,
              { backgroundColor: statusColors[item.status] || '#6b7280' },
            ]}
          >
            <Text style={styles.statusText}>{statusLabels[item.status]}</Text>
          </View>
        </View>

        <View style={styles.patientInfo}>
          <Text style={styles.patientName}>
            {item.patient?.first_name} {item.patient?.last_name}
          </Text>
          {item.is_first_visit && (
            <View style={styles.firstVisitBadge}>
              <Text style={styles.firstVisitText}>1ère visite</Text>
            </View>
          )}
        </View>

        {item.reason && <Text style={styles.reason}>{item.reason}</Text>}

        {item.patient && (
          <View style={styles.patientDetails}>
            <Text style={styles.detailText}>📞 {item.patient.phone}</Text>
            {item.patient.date_of_birth && (
              <Text style={styles.detailText}>
                🎂 {format(new Date(item.patient.date_of_birth), 'dd/MM/yyyy')}
              </Text>
            )}
          </View>
        )}

        {item.notes && (
          <View style={styles.notesContainer}>
            <Text style={styles.notesLabel}>Notes:</Text>
            <Text style={styles.notesText}>{item.notes}</Text>
          </View>
        )}
      </TouchableOpacity>
    );
  };

  const renderEmptyState = () => (
    <View style={styles.emptyState}>
      <Text style={styles.emptyStateText}>Aucun rendez-vous pour cette date</Text>
    </View>
  );

  const renderHeader = () => {
    const appointmentsByStatus = appointments.reduce(
      (acc, apt) => {
        acc[apt.status] = (acc[apt.status] || 0) + 1;
        return acc;
      },
      {} as Record<string, number>
    );

    return (
      <View style={styles.statsContainer}>
        <View style={styles.statCard}>
          <Text style={styles.statNumber}>{appointments.length}</Text>
          <Text style={styles.statLabel}>Total</Text>
        </View>
        <View style={styles.statCard}>
          <Text style={[styles.statNumber, { color: '#8b5cf6' }]}>
            {appointmentsByStatus.checked_in || 0}
          </Text>
          <Text style={styles.statLabel}>En attente</Text>
        </View>
        <View style={styles.statCard}>
          <Text style={[styles.statNumber, { color: '#06b6d4' }]}>
            {appointmentsByStatus.in_consultation || 0}
          </Text>
          <Text style={styles.statLabel}>En cours</Text>
        </View>
        <View style={styles.statCard}>
          <Text style={[styles.statNumber, { color: '#10b981' }]}>
            {appointmentsByStatus.completed || 0}
          </Text>
          <Text style={styles.statLabel}>Terminés</Text>
        </View>
      </View>
    );
  };

  if (isLoading && !isRefetching) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
        <Text style={styles.loadingText}>Chargement de l'agenda...</Text>
      </View>
    );
  }

  return (
    <View style={styles.container}>
      <View style={styles.dateNavigator}>
        <TouchableOpacity style={styles.dateButton} onPress={() => changeDate(-1)}>
          <Text style={styles.dateButtonText}>◀ Veille</Text>
        </TouchableOpacity>
        <View style={styles.currentDate}>
          <Text style={styles.currentDateText}>
            {format(new Date(selectedDate), 'EEEE d MMMM yyyy', { locale: fr })}
          </Text>
        </View>
        <TouchableOpacity style={styles.dateButton} onPress={() => changeDate(1)}>
          <Text style={styles.dateButtonText}>Lendemain ▶</Text>
        </TouchableOpacity>
      </View>

      <TouchableOpacity
        style={styles.todayButton}
        onPress={() => setSelectedDate(format(new Date(), 'yyyy-MM-dd'))}
      >
        <Text style={styles.todayButtonText}>Aujourd'hui</Text>
      </TouchableOpacity>

      <FlatList
        data={appointments}
        renderItem={renderAppointment}
        keyExtractor={(item) => item.id.toString()}
        ListHeaderComponent={renderHeader}
        ListEmptyComponent={renderEmptyState}
        contentContainerStyle={styles.listContent}
        refreshControl={
          <RefreshControl
            refreshing={isRefetching}
            onRefresh={refetch}
            colors={['#3b82f6']}
            tintColor="#3b82f6"
          />
        }
      />
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  loadingContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#f5f5f5',
  },
  loadingText: {
    marginTop: 12,
    fontSize: 16,
    color: '#6b7280',
  },
  dateNavigator: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    padding: 16,
    backgroundColor: '#fff',
    borderBottomWidth: 1,
    borderBottomColor: '#e5e7eb',
  },
  dateButton: {
    padding: 8,
  },
  dateButtonText: {
    fontSize: 14,
    color: '#3b82f6',
    fontWeight: '600',
  },
  currentDate: {
    flex: 1,
    alignItems: 'center',
  },
  currentDateText: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#1f2937',
    textTransform: 'capitalize',
  },
  todayButton: {
    backgroundColor: '#3b82f6',
    margin: 16,
    marginBottom: 8,
    padding: 12,
    borderRadius: 8,
    alignItems: 'center',
  },
  todayButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: 'bold',
  },
  statsContainer: {
    flexDirection: 'row',
    padding: 16,
    paddingTop: 8,
    gap: 12,
  },
  statCard: {
    flex: 1,
    backgroundColor: '#fff',
    padding: 12,
    borderRadius: 8,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.1,
    shadowRadius: 2,
    elevation: 2,
  },
  statNumber: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#3b82f6',
  },
  statLabel: {
    fontSize: 12,
    color: '#6b7280',
    marginTop: 4,
  },
  listContent: {
    padding: 16,
    paddingTop: 8,
  },
  appointmentCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    marginBottom: 12,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  currentAppointment: {
    borderLeftWidth: 4,
    borderLeftColor: '#06b6d4',
  },
  appointmentHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 12,
  },
  appointmentTime: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#1f2937',
  },
  statusBadge: {
    paddingHorizontal: 12,
    paddingVertical: 4,
    borderRadius: 12,
  },
  statusText: {
    color: '#fff',
    fontSize: 12,
    fontWeight: '600',
  },
  patientInfo: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 8,
  },
  patientName: {
    fontSize: 16,
    fontWeight: '600',
    color: '#374151',
  },
  firstVisitBadge: {
    marginLeft: 8,
    backgroundColor: '#fef3c7',
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 8,
  },
  firstVisitText: {
    fontSize: 10,
    color: '#92400e',
    fontWeight: '600',
  },
  reason: {
    fontSize: 14,
    color: '#6b7280',
    marginBottom: 8,
  },
  patientDetails: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
    marginTop: 8,
  },
  detailText: {
    fontSize: 12,
    color: '#6b7280',
  },
  notesContainer: {
    marginTop: 12,
    padding: 12,
    backgroundColor: '#f9fafb',
    borderRadius: 8,
  },
  notesLabel: {
    fontSize: 12,
    fontWeight: '600',
    color: '#374151',
    marginBottom: 4,
  },
  notesText: {
    fontSize: 12,
    color: '#6b7280',
  },
  emptyState: {
    padding: 48,
    alignItems: 'center',
  },
  emptyStateText: {
    fontSize: 16,
    color: '#9ca3af',
    textAlign: 'center',
  },
});
