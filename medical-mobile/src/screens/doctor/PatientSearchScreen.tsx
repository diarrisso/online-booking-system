import React, { useState, useCallback } from 'react';
import {
  View,
  Text,
  TextInput,
  FlatList,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  Image,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useQuery } from '@tanstack/react-query';
import { debounce } from 'lodash';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { apiClient } from '../../services/apiClient';
import { Patient, ApiResponse, PaginatedResponse } from '../../types/api.types';
import { QUERY_KEYS } from '../../constants/config';

type PatientSearchScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'PatientSearch'
>;

interface Props {
  navigation: PatientSearchScreenNavigationProp;
}

interface PatientWithNextAppointment extends Patient {
  next_appointment?: {
    id: number;
    appointment_date: string;
    appointment_time: string;
    reason: string;
  };
  total_consultations: number;
  total_prescriptions: number;
  total_certificates: number;
  last_visit?: string;
}

/**
 * Search patients by name
 */
const searchPatients = async (query: string): Promise<PatientWithNextAppointment[]> => {
  if (!query || query.length < 2) {
    return [];
  }

  const { data } = await apiClient.get<ApiResponse<{ patients: PatientWithNextAppointment[] }>>(
    '/doctor/patients/search',
    { params: { query } }
  );
  return data.data?.patients || [];
};

export default function PatientSearchScreen({ navigation }: Props) {
  const [searchQuery, setSearchQuery] = useState('');
  const [debouncedQuery, setDebouncedQuery] = useState('');

  // Debounce search to avoid too many API calls
  const debouncedSearch = useCallback(
    debounce((text: string) => {
      setDebouncedQuery(text);
    }, 500),
    []
  );

  const handleSearchChange = (text: string) => {
    setSearchQuery(text);
    debouncedSearch(text);
  };

  const { data, isLoading } = useQuery({
    queryKey: [QUERY_KEYS.PROFILE, 'search', debouncedQuery],
    queryFn: () => searchPatients(debouncedQuery),
    enabled: debouncedQuery.length >= 2,
  });

  const patients = data || [];

  const handleSelectPatient = (patient: PatientWithNextAppointment) => {
    // Navigate to patient medical record
    navigation.navigate('PatientMedicalRecord', { patientId: patient.id });
  };

  const renderPatient = ({ item }: { item: PatientWithNextAppointment }) => {
    return (
      <TouchableOpacity style={styles.patientCard} onPress={() => handleSelectPatient(item)}>
        <View style={styles.patientAvatar}>
          <Text style={styles.patientInitials}>
            {item.first_name[0]}{item.last_name[0]}
          </Text>
        </View>

        <View style={styles.patientInfo}>
          <Text style={styles.patientName}>
            {item.first_name} {item.last_name}
          </Text>

          <View style={styles.patientDetails}>
            <Text style={styles.detailText}>📞 {item.phone}</Text>
            {item.date_of_birth && (
              <Text style={styles.detailText}>
                🎂 {new Date(item.date_of_birth).toLocaleDateString('fr-FR')}
              </Text>
            )}
          </View>

          {item.next_appointment && (
            <View style={styles.nextAppointment}>
              <Text style={styles.nextAppointmentLabel}>Prochain RDV:</Text>
              <Text style={styles.nextAppointmentText}>
                {new Date(item.next_appointment.appointment_date).toLocaleDateString('fr-FR')} à{' '}
                {item.next_appointment.appointment_time}
              </Text>
            </View>
          )}

          <View style={styles.statsRow}>
            <View style={styles.statBadge}>
              <Text style={styles.statNumber}>{item.total_consultations}</Text>
              <Text style={styles.statLabel}>Consultations</Text>
            </View>
            <View style={styles.statBadge}>
              <Text style={styles.statNumber}>{item.total_prescriptions}</Text>
              <Text style={styles.statLabel}>Ordonnances</Text>
            </View>
            <View style={styles.statBadge}>
              <Text style={styles.statNumber}>{item.total_certificates}</Text>
              <Text style={styles.statLabel}>Certificats</Text>
            </View>
          </View>

          {item.last_visit && (
            <Text style={styles.lastVisit}>
              Dernière visite: {new Date(item.last_visit).toLocaleDateString('fr-FR')}
            </Text>
          )}
        </View>

        <View style={styles.arrow}>
          <Text style={styles.arrowText}>›</Text>
        </View>
      </TouchableOpacity>
    );
  };

  const renderEmptyState = () => {
    if (searchQuery.length < 2) {
      return (
        <View style={styles.emptyState}>
          <Text style={styles.emptyStateIcon}>🔍</Text>
          <Text style={styles.emptyStateText}>
            Entrez au moins 2 caractères pour rechercher un patient
          </Text>
        </View>
      );
    }

    if (isLoading) {
      return (
        <View style={styles.emptyState}>
          <ActivityIndicator size="large" color="#3b82f6" />
          <Text style={styles.emptyStateText}>Recherche en cours...</Text>
        </View>
      );
    }

    return (
      <View style={styles.emptyState}>
        <Text style={styles.emptyStateIcon}>👤</Text>
        <Text style={styles.emptyStateText}>Aucun patient trouvé</Text>
      </View>
    );
  };

  return (
    <View style={styles.container}>
      <View style={styles.searchContainer}>
        <View style={styles.searchInputContainer}>
          <Text style={styles.searchIcon}>🔍</Text>
          <TextInput
            style={styles.searchInput}
            placeholder="Rechercher par nom ou prénom..."
            value={searchQuery}
            onChangeText={handleSearchChange}
            autoCapitalize="words"
            autoCorrect={false}
            autoFocus
          />
          {searchQuery.length > 0 && (
            <TouchableOpacity onPress={() => handleSearchChange('')} style={styles.clearButton}>
              <Text style={styles.clearButtonText}>✕</Text>
            </TouchableOpacity>
          )}
        </View>
      </View>

      <FlatList
        data={patients}
        renderItem={renderPatient}
        keyExtractor={(item) => item.id.toString()}
        ListEmptyComponent={renderEmptyState}
        contentContainerStyle={styles.listContent}
      />
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  searchContainer: {
    backgroundColor: '#fff',
    padding: 16,
    borderBottomWidth: 1,
    borderBottomColor: '#e5e7eb',
  },
  searchInputContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#f9fafb',
    borderRadius: 12,
    paddingHorizontal: 12,
    borderWidth: 1,
    borderColor: '#e5e7eb',
  },
  searchIcon: {
    fontSize: 20,
    marginRight: 8,
  },
  searchInput: {
    flex: 1,
    paddingVertical: 12,
    fontSize: 16,
    color: '#1f2937',
  },
  clearButton: {
    padding: 4,
  },
  clearButtonText: {
    fontSize: 20,
    color: '#9ca3af',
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
    alignItems: 'center',
  },
  patientAvatar: {
    width: 50,
    height: 50,
    borderRadius: 25,
    backgroundColor: '#3b82f6',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
  },
  patientInitials: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#fff',
  },
  patientInfo: {
    flex: 1,
  },
  patientName: {
    fontSize: 18,
    fontWeight: '600',
    color: '#1f2937',
    marginBottom: 4,
  },
  patientDetails: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
    marginBottom: 8,
  },
  detailText: {
    fontSize: 12,
    color: '#6b7280',
  },
  nextAppointment: {
    backgroundColor: '#dbeafe',
    padding: 8,
    borderRadius: 8,
    marginBottom: 8,
  },
  nextAppointmentLabel: {
    fontSize: 12,
    fontWeight: '600',
    color: '#1e40af',
  },
  nextAppointmentText: {
    fontSize: 12,
    color: '#1e40af',
  },
  statsRow: {
    flexDirection: 'row',
    gap: 8,
    marginBottom: 8,
  },
  statBadge: {
    alignItems: 'center',
    paddingHorizontal: 8,
    paddingVertical: 4,
    backgroundColor: '#f9fafb',
    borderRadius: 8,
  },
  statNumber: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#3b82f6',
  },
  statLabel: {
    fontSize: 10,
    color: '#6b7280',
  },
  lastVisit: {
    fontSize: 12,
    color: '#9ca3af',
    fontStyle: 'italic',
  },
  arrow: {
    marginLeft: 8,
  },
  arrowText: {
    fontSize: 24,
    color: '#9ca3af',
  },
  emptyState: {
    padding: 48,
    alignItems: 'center',
  },
  emptyStateIcon: {
    fontSize: 48,
    marginBottom: 16,
  },
  emptyStateText: {
    fontSize: 16,
    color: '#9ca3af',
    textAlign: 'center',
  },
});
