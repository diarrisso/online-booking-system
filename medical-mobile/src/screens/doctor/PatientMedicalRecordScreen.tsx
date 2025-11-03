import React from 'react';
import {
  View,
  Text,
  ScrollView,
  StyleSheet,
  ActivityIndicator,
  TouchableOpacity,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RouteProp } from '@react-navigation/native';
import { useQuery } from '@tanstack/react-query';
import { format } from 'date-fns';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { apiClient } from '../../services/apiClient';
import { Patient, Appointment, ApiResponse } from '../../types/api.types';
import { QUERY_KEYS } from '../../constants/config';

type PatientMedicalRecordScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'PatientMedicalRecord'
>;

type PatientMedicalRecordScreenRouteProp = RouteProp<
  RootStackParamList,
  'PatientMedicalRecord'
>;

interface Props {
  navigation: PatientMedicalRecordScreenNavigationProp;
  route: PatientMedicalRecordScreenRouteProp;
}

interface MedicalRecord {
  patient: Patient;
  appointments: Appointment[];
  consultations: any[];
  prescriptions: any[];
  certificates: any[];
  invoices: any[];
}

/**
 * Fetch patient medical record
 */
const fetchPatientMedicalRecord = async (patientId: number): Promise<MedicalRecord> => {
  const { data } = await apiClient.get<ApiResponse<MedicalRecord>>(
    `/doctor/patients/${patientId}/medical-record`
  );
  return data.data as MedicalRecord;
};

export default function PatientMedicalRecordScreen({ navigation, route }: Props) {
  const { patientId } = route.params;

  const { data, isLoading, refetch } = useQuery({
    queryKey: [QUERY_KEYS.PROFILE, 'medical-record', patientId],
    queryFn: () => fetchPatientMedicalRecord(patientId),
  });

  if (isLoading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
        <Text style={styles.loadingText}>Chargement du dossier médical...</Text>
      </View>
    );
  }

  if (!data) {
    return (
      <View style={styles.errorContainer}>
        <Text style={styles.errorText}>Erreur lors du chargement du dossier</Text>
        <TouchableOpacity style={styles.retryButton} onPress={() => refetch()}>
          <Text style={styles.retryButtonText}>Réessayer</Text>
        </TouchableOpacity>
      </View>
    );
  }

  const { patient, appointments, consultations, prescriptions, certificates, invoices } = data;

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Patient Info */}
      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Informations Patient</Text>
        <View style={styles.card}>
          <View style={styles.infoRow}>
            <Text style={styles.label}>Nom complet:</Text>
            <Text style={styles.value}>
              {patient.first_name} {patient.last_name}
            </Text>
          </View>
          <View style={styles.infoRow}>
            <Text style={styles.label}>Date de naissance:</Text>
            <Text style={styles.value}>
              {format(new Date(patient.date_of_birth), 'dd/MM/yyyy')}
            </Text>
          </View>
          <View style={styles.infoRow}>
            <Text style={styles.label}>Genre:</Text>
            <Text style={styles.value}>
              {patient.gender === 'male' ? 'Masculin' : patient.gender === 'female' ? 'Féminin' : 'Autre'}
            </Text>
          </View>
          <View style={styles.infoRow}>
            <Text style={styles.label}>Téléphone:</Text>
            <Text style={styles.value}>{patient.phone}</Text>
          </View>
          {patient.blood_type && (
            <View style={styles.infoRow}>
              <Text style={styles.label}>Groupe sanguin:</Text>
              <Text style={styles.value}>{patient.blood_type}</Text>
            </View>
          )}
          {patient.allergies && (
            <View style={styles.infoRow}>
              <Text style={styles.label}>Allergies:</Text>
              <Text style={[styles.value, styles.alertText]}>{patient.allergies}</Text>
            </View>
          )}
        </View>
      </View>

      {/* Recent Appointments */}
      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Rendez-vous Récents ({appointments.length})</Text>
        {appointments.slice(0, 5).map((appointment) => (
          <View key={appointment.id} style={styles.card}>
            <View style={styles.infoRow}>
              <Text style={styles.label}>Date:</Text>
              <Text style={styles.value}>
                {format(new Date(appointment.appointment_date), 'dd/MM/yyyy')} à{' '}
                {appointment.appointment_time}
              </Text>
            </View>
            <View style={styles.infoRow}>
              <Text style={styles.label}>Statut:</Text>
              <Text style={[styles.value, getStatusStyle(appointment.status)]}>
                {getStatusLabel(appointment.status)}
              </Text>
            </View>
            {appointment.reason && (
              <View style={styles.infoRow}>
                <Text style={styles.label}>Motif:</Text>
                <Text style={styles.value}>{appointment.reason}</Text>
              </View>
            )}
          </View>
        ))}
      </View>

      {/* Consultations */}
      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Consultations ({consultations.length})</Text>
        {consultations.length === 0 ? (
          <Text style={styles.emptyText}>Aucune consultation</Text>
        ) : (
          consultations.slice(0, 5).map((consultation, index) => (
            <View key={index} style={styles.card}>
              <Text style={styles.cardTitle}>Consultation #{consultation.id}</Text>
              <Text style={styles.value}>{consultation.notes}</Text>
            </View>
          ))
        )}
      </View>

      {/* Prescriptions */}
      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Ordonnances ({prescriptions.length})</Text>
        {prescriptions.length === 0 ? (
          <Text style={styles.emptyText}>Aucune ordonnance</Text>
        ) : (
          prescriptions.slice(0, 5).map((prescription, index) => (
            <View key={index} style={styles.card}>
              <Text style={styles.cardTitle}>Ordonnance #{prescription.id}</Text>
              <Text style={styles.value}>
                {format(new Date(prescription.created_at), 'dd/MM/yyyy')}
              </Text>
            </View>
          ))
        )}
      </View>

      {/* Certificates */}
      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Certificats ({certificates.length})</Text>
        {certificates.length === 0 ? (
          <Text style={styles.emptyText}>Aucun certificat</Text>
        ) : (
          certificates.slice(0, 5).map((certificate, index) => (
            <View key={index} style={styles.card}>
              <Text style={styles.cardTitle}>{certificate.title}</Text>
              <Text style={styles.value}>
                {format(new Date(certificate.created_at), 'dd/MM/yyyy')}
              </Text>
            </View>
          ))
        )}
      </View>

      {/* Invoices */}
      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Factures ({invoices.length})</Text>
        {invoices.length === 0 ? (
          <Text style={styles.emptyText}>Aucune facture</Text>
        ) : (
          invoices.slice(0, 5).map((invoice, index) => (
            <View key={index} style={styles.card}>
              <View style={styles.infoRow}>
                <Text style={styles.label}>Facture #{invoice.invoice_number}</Text>
                <Text style={[styles.value, { fontWeight: 'bold' }]}>
                  {invoice.total_amount} €
                </Text>
              </View>
              <Text style={styles.value}>
                {format(new Date(invoice.created_at), 'dd/MM/yyyy')}
              </Text>
            </View>
          ))
        )}
      </View>
    </ScrollView>
  );
}

const getStatusLabel = (status: string): string => {
  const labels: Record<string, string> = {
    pending: 'En attente',
    confirmed: 'Confirmé',
    completed: 'Terminé',
    cancelled: 'Annulé',
    checked_in: 'Arrivé',
    in_consultation: 'En consultation',
  };
  return labels[status] || status;
};

const getStatusStyle = (status: string) => {
  const colors: Record<string, any> = {
    pending: { color: '#f59e0b' },
    confirmed: { color: '#3b82f6' },
    completed: { color: '#10b981' },
    cancelled: { color: '#ef4444' },
    checked_in: { color: '#8b5cf6' },
    in_consultation: { color: '#06b6d4' },
  };
  return colors[status] || {};
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  content: {
    padding: 16,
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
  errorContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    padding: 24,
  },
  errorText: {
    fontSize: 16,
    color: '#ef4444',
    textAlign: 'center',
    marginBottom: 16,
  },
  retryButton: {
    backgroundColor: '#3b82f6',
    paddingHorizontal: 24,
    paddingVertical: 12,
    borderRadius: 8,
  },
  retryButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: '600',
  },
  section: {
    marginBottom: 24,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#1f2937',
    marginBottom: 12,
  },
  card: {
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
  cardTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#374151',
    marginBottom: 8,
  },
  infoRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    marginBottom: 8,
  },
  label: {
    fontSize: 14,
    color: '#6b7280',
    fontWeight: '500',
  },
  value: {
    fontSize: 14,
    color: '#1f2937',
    flex: 1,
    textAlign: 'right',
  },
  alertText: {
    color: '#ef4444',
    fontWeight: '600',
  },
  emptyText: {
    fontSize: 14,
    color: '#9ca3af',
    fontStyle: 'italic',
  },
});
