import React, { useState } from 'react';
import {
  View,
  Text,
  TextInput,
  ScrollView,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  Platform,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Calendar } from 'react-native-calendars';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { appointmentService } from '../../services/appointmentService';
import { Doctor, AvailableSlot } from '../../types/api.types';
import { QUERY_KEYS } from '../../constants/config';
import { toast } from '../../utils/toast';

type BookAppointmentScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'BookAppointment'
>;

interface Props {
  navigation: BookAppointmentScreenNavigationProp;
}

export default function BookAppointmentScreen({ navigation }: Props) {
  const queryClient = useQueryClient();
  const [selectedDoctor, setSelectedDoctor] = useState<Doctor | null>(null);
  const [selectedDate, setSelectedDate] = useState<string>('');
  const [selectedSlot, setSelectedSlot] = useState<string>('');
  const [reason, setReason] = useState('');

  // Fetch doctors
  const { data: doctorsData, isLoading: loadingDoctors } = useQuery({
    queryKey: [QUERY_KEYS.DOCTORS],
    queryFn: () => appointmentService.getDoctors(),
  });

  // API returns paginated data: response.data.data.data (success.data.paginatedData.items)
  const doctors = doctorsData?.data?.data || [];

  // Fetch available slots when doctor and date are selected
  const {
    data: slotsData,
    isLoading: loadingSlots,
    refetch: refetchSlots,
  } = useQuery({
    queryKey: [QUERY_KEYS.AVAILABLE_SLOTS, selectedDoctor?.id, selectedDate],
    queryFn: () =>
      appointmentService.getAvailableSlots(selectedDoctor!.id, selectedDate),
    enabled: !!selectedDoctor && !!selectedDate,
  });

  const availableSlots = slotsData?.data?.available_slots || [];

  // Create appointment mutation
  const createAppointmentMutation = useMutation({
    mutationFn: appointmentService.createAppointment,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: [QUERY_KEYS.APPOINTMENTS] });
      toast.success('Votre rendez-vous a été créé avec succès !');
      setTimeout(() => navigation.goBack(), 1500);
    },
    onError: (error: any) => {
      toast.error(error.response?.data?.message || 'Impossible de créer le rendez-vous');
    },
  });

  const handleCreateAppointment = () => {
    if (!selectedDoctor || !selectedDate || !selectedSlot) {
      toast.error('Veuillez sélectionner un médecin, une date et un créneau');
      return;
    }

    if (!reason.trim()) {
      toast.error('Veuillez indiquer le motif de votre consultation');
      return;
    }

    createAppointmentMutation.mutate({
      doctor_id: selectedDoctor.id,
      appointment_date: selectedDate,
      appointment_time: selectedSlot,
      reason: reason.trim(),
    });
  };

  const getMinDate = () => {
    const today = new Date();
    return today.toISOString().split('T')[0];
  };

  const getMaxDate = () => {
    const maxDate = new Date();
    maxDate.setMonth(maxDate.getMonth() + 3); // 3 months ahead
    return maxDate.toISOString().split('T')[0];
  };

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Step 1: Select Doctor */}
      <View style={styles.section}>
        <Text style={styles.sectionTitle}>1. Choisir un médecin</Text>

        {loadingDoctors ? (
          <ActivityIndicator size="large" color="#3b82f6" />
        ) : Platform.OS === 'web' ? (
          <View style={styles.selectContainer}>
            <select
              value={selectedDoctor?.id || ''}
              onChange={(e) => {
                const doctorId = parseInt(e.target.value);
                const doctor = doctors.find((d) => d.id === doctorId);
                setSelectedDoctor(doctor || null);
                setSelectedDate('');
                setSelectedSlot('');
              }}
              style={{
                padding: 12,
                borderRadius: 8,
                border: '1px solid #d1d5db',
                fontSize: 16,
                width: '100%',
                backgroundColor: '#fff',
              }}
            >
              <option value="">-- Sélectionnez un médecin --</option>
              {doctors.map((doctor) => (
                <option key={doctor.id} value={doctor.id}>
                  Dr. {doctor.first_name} {doctor.last_name}
                  {doctor.specialty ? ` - ${doctor.specialty}` : ''}
                </option>
              ))}
            </select>
          </View>
        ) : (
          <View style={styles.doctorsList}>
            {doctors.map((doctor) => (
              <TouchableOpacity
                key={doctor.id}
                style={[
                  styles.doctorCard,
                  selectedDoctor?.id === doctor.id && styles.doctorCardSelected,
                ]}
                onPress={() => {
                  setSelectedDoctor(doctor);
                  setSelectedDate('');
                  setSelectedSlot('');
                }}
              >
                <View style={styles.doctorAvatar}>
                  <Text style={styles.doctorAvatarText}>
                    {doctor.first_name?.[0] || 'D'}
                    {doctor.last_name?.[0] || 'R'}
                  </Text>
                </View>
                <View style={styles.doctorInfo}>
                  <Text style={styles.doctorName}>
                    Dr. {doctor.first_name} {doctor.last_name}
                  </Text>
                  {doctor.specialty && (
                    <Text style={styles.doctorSpecialization}>
                      {doctor.specialty}
                    </Text>
                  )}
                </View>
                {selectedDoctor?.id === doctor.id && (
                  <Text style={styles.checkmark}>✓</Text>
                )}
              </TouchableOpacity>
            ))}
          </View>
        )}
      </View>

      {/* Step 2: Select Date */}
      {selectedDoctor && (
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>2. Choisir une date</Text>

          <Calendar
            minDate={getMinDate()}
            maxDate={getMaxDate()}
            onDayPress={(day) => {
              setSelectedDate(day.dateString);
              setSelectedSlot('');
            }}
            markedDates={{
              [selectedDate]: {
                selected: true,
                selectedColor: '#3b82f6',
              },
            }}
            theme={{
              todayTextColor: '#3b82f6',
              selectedDayBackgroundColor: '#3b82f6',
              selectedDayTextColor: '#fff',
              arrowColor: '#3b82f6',
            }}
          />
        </View>
      )}

      {/* Step 3: Select Time Slot */}
      {selectedDoctor && selectedDate && (
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>3. Choisir un créneau horaire</Text>

          {loadingSlots ? (
            <ActivityIndicator size="large" color="#3b82f6" />
          ) : availableSlots.length === 0 ? (
            <View style={styles.emptySlots}>
              <Text style={styles.emptySlotsText}>
                Aucun créneau disponible pour cette date
              </Text>
            </View>
          ) : (
            <View style={styles.slotsGrid}>
              {availableSlots.map((slot) => (
                <TouchableOpacity
                  key={slot.time}
                  style={[
                    styles.slotButton,
                    selectedSlot === slot.time && styles.slotButtonSelected,
                  ]}
                  onPress={() => setSelectedSlot(slot.time)}
                >
                  <Text
                    style={[
                      styles.slotButtonText,
                      selectedSlot === slot.time && styles.slotButtonTextSelected,
                    ]}
                  >
                    {slot.formatted}
                  </Text>
                </TouchableOpacity>
              ))}
            </View>
          )}
        </View>
      )}

      {/* Step 4: Enter Reason */}
      {selectedDoctor && selectedDate && selectedSlot && (
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>4. Motif de la consultation</Text>

          <View style={styles.inputContainer}>
            <Text style={styles.inputLabel}>Décrivez votre problème de santé</Text>
            <TextInput
              style={styles.textArea}
              placeholder="Ex: Douleur au dos, consultation de suivi, examen médical..."
              value={reason}
              onChangeText={setReason}
              multiline
              numberOfLines={4}
              textAlignVertical="top"
            />
          </View>
        </View>
      )}

      {/* Summary & Confirm Button */}
      {selectedDoctor && selectedDate && selectedSlot && reason.trim() && (
        <View style={styles.section}>
          <View style={styles.summaryCard}>
            <Text style={styles.summaryTitle}>Récapitulatif</Text>

            <View style={styles.summaryRow}>
              <Text style={styles.summaryLabel}>Médecin :</Text>
              <Text style={styles.summaryValue}>
                Dr. {selectedDoctor.first_name} {selectedDoctor.last_name}
              </Text>
            </View>

            <View style={styles.summaryRow}>
              <Text style={styles.summaryLabel}>Date :</Text>
              <Text style={styles.summaryValue}>
                {new Date(selectedDate).toLocaleDateString('fr-FR', {
                  weekday: 'long',
                  day: 'numeric',
                  month: 'long',
                  year: 'numeric',
                })}
              </Text>
            </View>

            <View style={styles.summaryRow}>
              <Text style={styles.summaryLabel}>Heure :</Text>
              <Text style={styles.summaryValue}>
                {availableSlots.find((s) => s.time === selectedSlot)?.formatted}
              </Text>
            </View>

            <View style={styles.summaryRow}>
              <Text style={styles.summaryLabel}>Motif :</Text>
              <Text style={styles.summaryValue}>{reason}</Text>
            </View>
          </View>

          <TouchableOpacity
            style={[
              styles.confirmButton,
              createAppointmentMutation.isPending && styles.confirmButtonDisabled,
            ]}
            onPress={handleCreateAppointment}
            disabled={createAppointmentMutation.isPending}
          >
            {createAppointmentMutation.isPending ? (
              <ActivityIndicator color="#fff" />
            ) : (
              <Text style={styles.confirmButtonText}>Confirmer le rendez-vous</Text>
            )}
          </TouchableOpacity>
        </View>
      )}
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  content: {
    padding: 16,
    paddingBottom: 32,
  },
  section: {
    marginBottom: 24,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 16,
  },
  doctorsList: {
    gap: 12,
  },
  doctorCard: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    borderWidth: 2,
    borderColor: 'transparent',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 2,
  },
  doctorCardSelected: {
    borderColor: '#3b82f6',
    backgroundColor: '#eff6ff',
  },
  doctorAvatar: {
    width: 56,
    height: 56,
    borderRadius: 28,
    backgroundColor: '#3b82f6',
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 16,
  },
  doctorAvatarText: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#fff',
  },
  doctorInfo: {
    flex: 1,
  },
  doctorName: {
    fontSize: 16,
    fontWeight: '600',
    color: '#111827',
    marginBottom: 4,
  },
  doctorSpecialization: {
    fontSize: 14,
    color: '#6b7280',
  },
  checkmark: {
    fontSize: 24,
    color: '#3b82f6',
    fontWeight: 'bold',
  },
  emptySlots: {
    padding: 32,
    alignItems: 'center',
  },
  emptySlotsText: {
    fontSize: 14,
    color: '#6b7280',
    textAlign: 'center',
  },
  slotsGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
  },
  slotButton: {
    paddingHorizontal: 20,
    paddingVertical: 12,
    borderRadius: 8,
    backgroundColor: '#fff',
    borderWidth: 1,
    borderColor: '#d1d5db',
    minWidth: 100,
    alignItems: 'center',
  },
  slotButtonSelected: {
    backgroundColor: '#3b82f6',
    borderColor: '#3b82f6',
  },
  slotButtonText: {
    fontSize: 14,
    fontWeight: '600',
    color: '#374151',
  },
  slotButtonTextSelected: {
    color: '#fff',
  },
  inputContainer: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 2,
  },
  inputLabel: {
    fontSize: 14,
    fontWeight: '600',
    color: '#374151',
    marginBottom: 8,
  },
  textArea: {
    borderWidth: 1,
    borderColor: '#d1d5db',
    borderRadius: 8,
    padding: 12,
    fontSize: 16,
    minHeight: 100,
    backgroundColor: '#f9fafb',
  },
  summaryCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 20,
    marginBottom: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 8,
    elevation: 4,
  },
  summaryTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 16,
  },
  summaryRow: {
    marginBottom: 12,
  },
  summaryLabel: {
    fontSize: 13,
    fontWeight: '600',
    color: '#6b7280',
    marginBottom: 4,
  },
  summaryValue: {
    fontSize: 15,
    color: '#374151',
  },
  confirmButton: {
    backgroundColor: '#3b82f6',
    borderRadius: 12,
    padding: 16,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.2,
    shadowRadius: 8,
    elevation: 4,
  },
  confirmButtonDisabled: {
    backgroundColor: '#9ca3af',
  },
  confirmButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: 'bold',
  },
});
