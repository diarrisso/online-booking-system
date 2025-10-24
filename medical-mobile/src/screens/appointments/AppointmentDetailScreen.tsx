import React from 'react';
import {
  View,
  Text,
  ScrollView,
  StyleSheet,
  ActivityIndicator,
  TouchableOpacity,
  Alert,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RouteProp } from '@react-navigation/native';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { appointmentService } from '../../services/appointmentService';
import { QUERY_KEYS } from '../../constants/config';
import { getErrorMessage } from '../../services/apiClient';

type AppointmentDetailNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'AppointmentDetail'
>;

type AppointmentDetailRouteProp = RouteProp<RootStackParamList, 'AppointmentDetail'>;

interface Props {
  navigation: AppointmentDetailNavigationProp;
  route: AppointmentDetailRouteProp;
}

export default function AppointmentDetailScreen({ navigation, route }: Props) {
  const { appointmentId } = route.params;
  const queryClient = useQueryClient();

  const { data, isLoading } = useQuery({
    queryKey: [QUERY_KEYS.APPOINTMENT_DETAIL, appointmentId],
    queryFn: () => appointmentService.getAppointment(appointmentId),
  });

  const cancelMutation = useMutation({
    mutationFn: (reason?: string) =>
      appointmentService.cancelAppointment(appointmentId, { reason }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: [QUERY_KEYS.APPOINTMENTS] });
      queryClient.invalidateQueries({ queryKey: [QUERY_KEYS.APPOINTMENT_DETAIL, appointmentId] });
      Alert.alert('Succès', 'Rendez-vous annulé avec succès');
    },
    onError: (error) => {
      Alert.alert('Erreur', getErrorMessage(error));
    },
  });

  const handleCancel = () => {
    Alert.alert(
      'Annuler le rendez-vous',
      'Êtes-vous sûr de vouloir annuler ce rendez-vous ?',
      [
        { text: 'Non', style: 'cancel' },
        {
          text: 'Oui, annuler',
          style: 'destructive',
          onPress: () => cancelMutation.mutate(),
        },
      ]
    );
  };

  if (isLoading) {
    return (
      <View style={styles.centerContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
      </View>
    );
  }

  const appointment = data?.data;

  if (!appointment) {
    return (
      <View style={styles.centerContainer}>
        <Text style={styles.errorText}>Rendez-vous introuvable</Text>
      </View>
    );
  }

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
    checked_in: 'Enregistré',
    in_consultation: 'En consultation',
  };

  const canCancel = ['pending', 'confirmed'].includes(appointment.status);

  return (
    <ScrollView style={styles.container}>
      <View style={styles.card}>
        <View
          style={[
            styles.statusBadge,
            { backgroundColor: statusColors[appointment.status] || '#6b7280' },
          ]}
        >
          <Text style={styles.statusText}>
            {statusLabels[appointment.status] || appointment.status}
          </Text>
        </View>

        <Text style={styles.sectionTitle}>Date et heure</Text>
        <Text style={styles.dateText}>
          {new Date(appointment.appointment_date).toLocaleDateString('fr-FR', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
          })}
        </Text>
        <Text style={styles.timeText}>{appointment.appointment_time}</Text>

        <View style={styles.divider} />

        <Text style={styles.sectionTitle}>Médecin</Text>
        {appointment.doctor?.user && (
          <View>
            <Text style={styles.doctorName}>
              Dr. {appointment.doctor.first_name} {appointment.doctor.last_name}
            </Text>
            {appointment.doctor.specialization && (
              <Text style={styles.specialization}>
                {appointment.doctor.specialization}
              </Text>
            )}
            {appointment.doctor.phone && (
              <Text style={styles.phone}>{appointment.doctor.phone}</Text>
            )}
          </View>
        )}

        <View style={styles.divider} />

        <Text style={styles.sectionTitle}>Informations</Text>
        {appointment.appointment_reference_number && (
          <View style={styles.infoRow}>
            <Text style={styles.infoLabel}>Référence :</Text>
            <Text style={styles.infoValue}>
              {appointment.appointment_reference_number}
            </Text>
          </View>
        )}

        {appointment.reason && (
          <View style={styles.infoRow}>
            <Text style={styles.infoLabel}>Motif :</Text>
            <Text style={styles.infoValue}>{appointment.reason}</Text>
          </View>
        )}

        {appointment.is_first_visit && (
          <Text style={styles.firstVisitBadge}>Première visite</Text>
        )}

        {appointment.notes && (
          <View style={styles.notesContainer}>
            <Text style={styles.sectionTitle}>Notes</Text>
            <Text style={styles.notesText}>{appointment.notes}</Text>
          </View>
        )}

        {appointment.cancellation_reason && (
          <View style={styles.cancellationContainer}>
            <Text style={styles.sectionTitle}>Raison d'annulation</Text>
            <Text style={styles.cancellationText}>
              {appointment.cancellation_reason}
            </Text>
          </View>
        )}
      </View>

      {canCancel && (
        <TouchableOpacity
          style={styles.cancelButton}
          onPress={handleCancel}
          disabled={cancelMutation.isPending}
        >
          {cancelMutation.isPending ? (
            <ActivityIndicator color="#fff" />
          ) : (
            <Text style={styles.cancelButtonText}>Annuler le rendez-vous</Text>
          )}
        </TouchableOpacity>
      )}
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  centerContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
  errorText: {
    fontSize: 16,
    color: '#ef4444',
  },
  card: {
    backgroundColor: '#fff',
    margin: 16,
    borderRadius: 12,
    padding: 20,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 8,
    elevation: 4,
  },
  statusBadge: {
    alignSelf: 'flex-start',
    paddingHorizontal: 16,
    paddingVertical: 6,
    borderRadius: 16,
    marginBottom: 20,
  },
  statusText: {
    fontSize: 14,
    fontWeight: '600',
    color: '#fff',
  },
  sectionTitle: {
    fontSize: 14,
    fontWeight: '600',
    color: '#6b7280',
    marginBottom: 8,
    marginTop: 4,
  },
  dateText: {
    fontSize: 18,
    fontWeight: '600',
    color: '#111827',
    textTransform: 'capitalize',
  },
  timeText: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#3b82f6',
    marginTop: 4,
  },
  divider: {
    height: 1,
    backgroundColor: '#e5e7eb',
    marginVertical: 20,
  },
  doctorName: {
    fontSize: 18,
    fontWeight: '600',
    color: '#111827',
  },
  specialization: {
    fontSize: 14,
    color: '#6b7280',
    marginTop: 4,
  },
  phone: {
    fontSize: 14,
    color: '#3b82f6',
    marginTop: 4,
  },
  infoRow: {
    flexDirection: 'row',
    marginBottom: 8,
  },
  infoLabel: {
    fontSize: 14,
    fontWeight: '500',
    color: '#6b7280',
    width: 100,
  },
  infoValue: {
    fontSize: 14,
    color: '#111827',
    flex: 1,
  },
  firstVisitBadge: {
    fontSize: 12,
    fontWeight: '600',
    color: '#f59e0b',
    backgroundColor: '#fef3c7',
    paddingHorizontal: 12,
    paddingVertical: 4,
    borderRadius: 12,
    alignSelf: 'flex-start',
    marginTop: 8,
  },
  notesContainer: {
    marginTop: 12,
  },
  notesText: {
    fontSize: 14,
    color: '#374151',
    lineHeight: 20,
  },
  cancellationContainer: {
    marginTop: 12,
    padding: 12,
    backgroundColor: '#fef2f2',
    borderRadius: 8,
  },
  cancellationText: {
    fontSize: 14,
    color: '#ef4444',
  },
  cancelButton: {
    backgroundColor: '#ef4444',
    margin: 16,
    marginTop: 0,
    borderRadius: 8,
    padding: 16,
    alignItems: 'center',
  },
  cancelButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: 'bold',
  },
});
