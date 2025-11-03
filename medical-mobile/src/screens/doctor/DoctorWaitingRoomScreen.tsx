import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  FlatList,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  RefreshControl,
  Alert,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { format } from 'date-fns';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { apiClient } from '../../services/apiClient';
import { echoService } from '../../services/echoService';
import { Appointment, ApiResponse } from '../../types/api.types';
import { QUERY_KEYS } from '../../constants/config';

type DoctorWaitingRoomScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'DoctorWaitingRoom'
>;

interface Props {
  navigation: DoctorWaitingRoomScreenNavigationProp;
}

interface WaitingRoomData {
  waiting_patients: Appointment[];
  in_consultation: Appointment | null;
  stats: {
    total_waiting: number;
    average_wait_time: number;
  };
}

/**
 * Fetch waiting room data
 */
const fetchWaitingRoom = async (): Promise<WaitingRoomData> => {
  const { data } = await apiClient.get<ApiResponse<WaitingRoomData>>(
    '/doctor/waiting-room'
  );
  return data.data as WaitingRoomData;
};

/**
 * Call next patient
 */
const callNextPatient = async (appointmentId: number): Promise<void> => {
  await apiClient.post(`/doctor/waiting-room/${appointmentId}/call`);
};

/**
 * Start consultation
 */
const startConsultation = async (appointmentId: number): Promise<void> => {
  await apiClient.post(`/doctor/appointments/${appointmentId}/start-consultation`);
};

export default function DoctorWaitingRoomScreen({ navigation }: Props) {
  const queryClient = useQueryClient();
  const [isListening, setIsListening] = useState(false);

  const { data, isLoading, refetch, isRefetching } = useQuery({
    queryKey: [QUERY_KEYS.APPOINTMENTS, 'waiting-room'],
    queryFn: fetchWaitingRoom,
  });

  const callPatientMutation = useMutation({
    mutationFn: callNextPatient,
    onSuccess: () => {
      refetch();
      Alert.alert('Succès', 'Le patient a été appelé');
    },
    onError: (error: any) => {
      Alert.alert('Erreur', error.message || 'Impossible d\'appeler le patient');
    },
  });

  const startConsultationMutation = useMutation({
    mutationFn: startConsultation,
    onSuccess: () => {
      refetch();
      Alert.alert('Succès', 'Consultation démarrée');
    },
    onError: (error: any) => {
      Alert.alert('Erreur', error.message || 'Impossible de démarrer la consultation');
    },
  });

  // Setup real-time updates with Laravel Echo
  useEffect(() => {
    const echo = echoService.getEcho();
    if (!echo) {
      console.warn('Echo not initialized for waiting room');
      return;
    }

    console.log('Setting up waiting room real-time updates');

    // Listen to waiting room updates
    const channel = echo.private('waiting-room')
      .listen('.patient.checked-in', (e: any) => {
        console.log('Patient checked in:', e);
        refetch();
      })
      .listen('.patient.called', (e: any) => {
        console.log('Patient called:', e);
        refetch();
      })
      .listen('.consultation.started', (e: any) => {
        console.log('Consultation started:', e);
        refetch();
      })
      .listen('.consultation.completed', (e: any) => {
        console.log('Consultation completed:', e);
        refetch();
      });

    setIsListening(true);

    return () => {
      echo.leave('waiting-room');
      setIsListening(false);
      console.log('Left waiting room channel');
    };
  }, [refetch]);

  const handleCallPatient = (appointmentId: number) => {
    Alert.alert(
      'Appeler le patient',
      'Voulez-vous appeler ce patient ?',
      [
        { text: 'Annuler', style: 'cancel' },
        {
          text: 'Appeler',
          onPress: () => callPatientMutation.mutate(appointmentId),
        },
      ]
    );
  };

  const handleStartConsultation = (appointmentId: number) => {
    Alert.alert(
      'Démarrer la consultation',
      'Voulez-vous démarrer cette consultation ?',
      [
        { text: 'Annuler', style: 'cancel' },
        {
          text: 'Démarrer',
          onPress: () => startConsultationMutation.mutate(appointmentId),
        },
      ]
    );
  };

  const renderPatient = ({ item, index }: { item: Appointment; index: number }) => {
    const waitTime = calculateWaitTime(item.appointment_time);

    return (
      <View style={styles.patientCard}>
        <View style={styles.queueNumber}>
          <Text style={styles.queueNumberText}>{index + 1}</Text>
        </View>

        <View style={styles.patientInfo}>
          <Text style={styles.patientName}>
            {item.patient?.first_name} {item.patient?.last_name}
          </Text>
          <Text style={styles.appointmentTime}>
            RDV: {item.appointment_time}
          </Text>
          <Text style={styles.waitTime}>
            ⏱️ Attente: {waitTime} min
          </Text>
          {item.reason && (
            <Text style={styles.reason} numberOfLines={2}>
              {item.reason}
            </Text>
          )}
        </View>

        <View style={styles.actions}>
          <TouchableOpacity
            style={styles.callButton}
            onPress={() => handleCallPatient(item.id)}
            disabled={callPatientMutation.isPending}
          >
            <Text style={styles.callButtonText}>📣 Appeler</Text>
          </TouchableOpacity>
          <TouchableOpacity
            style={styles.startButton}
            onPress={() => handleStartConsultation(item.id)}
            disabled={startConsultationMutation.isPending}
          >
            <Text style={styles.startButtonText}>▶ Consulter</Text>
          </TouchableOpacity>
        </View>
      </View>
    );
  };

  const renderCurrentConsultation = () => {
    if (!data?.in_consultation) return null;

    const consultation = data.in_consultation;
    return (
      <View style={styles.currentConsultationCard}>
        <Text style={styles.currentConsultationTitle}>🩺 En consultation</Text>
        <View style={styles.currentPatientInfo}>
          <Text style={styles.currentPatientName}>
            {consultation.patient?.first_name} {consultation.patient?.last_name}
          </Text>
          <Text style={styles.currentPatientTime}>
            Depuis: {format(new Date(), 'HH:mm')}
          </Text>
        </View>
        <TouchableOpacity
          style={styles.viewPatientButton}
          onPress={() =>
            navigation.navigate('PatientMedicalRecord', {
              patientId: consultation.patient_id,
            })
          }
        >
          <Text style={styles.viewPatientButtonText}>Voir le dossier</Text>
        </TouchableOpacity>
      </View>
    );
  };

  const renderStats = () => {
    if (!data) return null;

    return (
      <View style={styles.statsContainer}>
        <View style={styles.statCard}>
          <Text style={styles.statNumber}>{data.stats.total_waiting}</Text>
          <Text style={styles.statLabel}>En attente</Text>
        </View>
        <View style={styles.statCard}>
          <Text style={styles.statNumber}>{data.stats.average_wait_time}</Text>
          <Text style={styles.statLabel}>Temps moyen (min)</Text>
        </View>
        <View style={[styles.statCard, isListening && styles.connectedCard]}>
          <Text style={styles.statIcon}>{isListening ? '🟢' : '🔴'}</Text>
          <Text style={styles.statLabel}>
            {isListening ? 'Connecté' : 'Déconnecté'}
          </Text>
        </View>
      </View>
    );
  };

  const renderEmptyState = () => (
    <View style={styles.emptyState}>
      <Text style={styles.emptyStateText}>Aucun patient en attente</Text>
    </View>
  );

  if (isLoading && !isRefetching) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
        <Text style={styles.loadingText}>Chargement de la salle d'attente...</Text>
      </View>
    );
  }

  return (
    <View style={styles.container}>
      {renderCurrentConsultation()}
      {renderStats()}

      <FlatList
        data={data?.waiting_patients || []}
        renderItem={renderPatient}
        keyExtractor={(item) => item.id.toString()}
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

/**
 * Calculate wait time in minutes
 */
const calculateWaitTime = (appointmentTime: string): number => {
  const now = new Date();
  const [hours, minutes] = appointmentTime.split(':').map(Number);
  const appointmentDate = new Date();
  appointmentDate.setHours(hours, minutes, 0, 0);

  const diff = now.getTime() - appointmentDate.getTime();
  return Math.max(0, Math.floor(diff / 60000));
};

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
  currentConsultationCard: {
    backgroundColor: '#06b6d4',
    padding: 16,
    margin: 16,
    marginBottom: 0,
    borderRadius: 12,
  },
  currentConsultationTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#fff',
    marginBottom: 12,
  },
  currentPatientInfo: {
    marginBottom: 12,
  },
  currentPatientName: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#fff',
  },
  currentPatientTime: {
    fontSize: 14,
    color: '#e0f2fe',
    marginTop: 4,
  },
  viewPatientButton: {
    backgroundColor: '#fff',
    padding: 12,
    borderRadius: 8,
    alignItems: 'center',
  },
  viewPatientButtonText: {
    color: '#06b6d4',
    fontSize: 14,
    fontWeight: '600',
  },
  statsContainer: {
    flexDirection: 'row',
    padding: 16,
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
  connectedCard: {
    backgroundColor: '#f0fdf4',
  },
  statNumber: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#3b82f6',
  },
  statIcon: {
    fontSize: 24,
  },
  statLabel: {
    fontSize: 12,
    color: '#6b7280',
    marginTop: 4,
    textAlign: 'center',
  },
  listContent: {
    padding: 16,
  },
  patientCard: {
    flexDirection: 'row',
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
  queueNumber: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: '#3b82f6',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
  },
  queueNumberText: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#fff',
  },
  patientInfo: {
    flex: 1,
  },
  patientName: {
    fontSize: 16,
    fontWeight: '600',
    color: '#1f2937',
    marginBottom: 4,
  },
  appointmentTime: {
    fontSize: 14,
    color: '#6b7280',
    marginBottom: 2,
  },
  waitTime: {
    fontSize: 14,
    color: '#f59e0b',
    fontWeight: '500',
    marginBottom: 4,
  },
  reason: {
    fontSize: 12,
    color: '#9ca3af',
  },
  actions: {
    gap: 8,
  },
  callButton: {
    backgroundColor: '#8b5cf6',
    paddingHorizontal: 12,
    paddingVertical: 8,
    borderRadius: 8,
    minWidth: 90,
  },
  callButtonText: {
    color: '#fff',
    fontSize: 12,
    fontWeight: '600',
    textAlign: 'center',
  },
  startButton: {
    backgroundColor: '#10b981',
    paddingHorizontal: 12,
    paddingVertical: 8,
    borderRadius: 8,
    minWidth: 90,
  },
  startButtonText: {
    color: '#fff',
    fontSize: 12,
    fontWeight: '600',
    textAlign: 'center',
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
