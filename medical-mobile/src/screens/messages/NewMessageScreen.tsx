import React, { useState } from 'react';
import {
  View,
  Text,
  ScrollView,
  TextInput,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  Alert,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { messageService } from '../../services/messageService';
import { QUERY_KEYS } from '../../constants/config';
import { getErrorMessage } from '../../services/apiClient';

type NewMessageScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'NewMessage'
>;

interface Props {
  navigation: NewMessageScreenNavigationProp;
}

export default function NewMessageScreen({ navigation }: Props) {
  const queryClient = useQueryClient();

  const [selectedDoctorId, setSelectedDoctorId] = useState<number | null>(null);
  const [subject, setSubject] = useState('');
  const [message, setMessage] = useState('');

  const { data: doctorsData, isLoading } = useQuery({
    queryKey: [QUERY_KEYS.DOCTORS],
    queryFn: messageService.getDoctors,
  });

  const sendMutation = useMutation({
    mutationFn: messageService.sendMessage,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: [QUERY_KEYS.MESSAGES] });
      Alert.alert('Succès', 'Message envoyé avec succès', [
        {
          text: 'OK',
          onPress: () => navigation.goBack(),
        },
      ]);
    },
    onError: (error) => {
      Alert.alert('Erreur', getErrorMessage(error));
    },
  });

  const doctors = doctorsData?.data || [];

  const handleSend = () => {
    if (!selectedDoctorId) {
      Alert.alert('Erreur', 'Veuillez sélectionner un médecin');
      return;
    }

    if (!message.trim()) {
      Alert.alert('Erreur', 'Veuillez saisir un message');
      return;
    }

    sendMutation.mutate({
      recipient_id: selectedDoctorId,
      subject: subject.trim() || undefined,
      message: message.trim(),
    });
  };

  if (isLoading) {
    return (
      <View style={styles.centerContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
      </View>
    );
  }

  return (
    <ScrollView style={styles.container}>
      <View style={styles.content}>
        <Text style={styles.title}>Nouveau message</Text>
        <Text style={styles.subtitle}>Envoyer un message à votre médecin</Text>

        {/* Doctor Selection */}
        <View style={styles.section}>
          <Text style={styles.label}>
            Destinataire <Text style={styles.required}>*</Text>
          </Text>
          {doctors.map((doctor) => (
            <TouchableOpacity
              key={doctor.id}
              style={[
                styles.doctorCard,
                selectedDoctorId === doctor.id && styles.doctorCardSelected,
              ]}
              onPress={() => setSelectedDoctorId(doctor.id)}
            >
              <View style={styles.doctorAvatar}>
                <Text style={styles.doctorAvatarText}>
                  {doctor.name.substring(0, 2).toUpperCase()}
                </Text>
              </View>
              <View style={styles.doctorInfo}>
                <Text style={styles.doctorName}>{doctor.name}</Text>
                {doctor.specialization && (
                  <Text style={styles.doctorSpecialization}>
                    {doctor.specialization}
                  </Text>
                )}
                <Text style={styles.doctorEmail}>{doctor.email}</Text>
              </View>
              <View style={styles.radioContainer}>
                {selectedDoctorId === doctor.id ? (
                  <View style={styles.radioSelected}>
                    <View style={styles.radioDot} />
                  </View>
                ) : (
                  <View style={styles.radioUnselected} />
                )}
              </View>
            </TouchableOpacity>
          ))}
        </View>

        {/* Subject */}
        <View style={styles.section}>
          <Text style={styles.label}>Sujet (optionnel)</Text>
          <TextInput
            style={styles.input}
            placeholder="Ex: Demande de rendez-vous"
            value={subject}
            onChangeText={setSubject}
            placeholderTextColor="#9ca3af"
            maxLength={255}
          />
        </View>

        {/* Message */}
        <View style={styles.section}>
          <Text style={styles.label}>
            Message <Text style={styles.required}>*</Text>
          </Text>
          <TextInput
            style={[styles.input, styles.messageInput]}
            placeholder="Tapez votre message ici..."
            value={message}
            onChangeText={setMessage}
            multiline
            numberOfLines={6}
            placeholderTextColor="#9ca3af"
            maxLength={1000}
          />
          <Text style={styles.charCount}>
            {message.length}/1000 caractères
          </Text>
        </View>

        {/* Send Button */}
        <TouchableOpacity
          style={[
            styles.sendButton,
            sendMutation.isPending && styles.sendButtonDisabled,
          ]}
          onPress={handleSend}
          disabled={sendMutation.isPending}
        >
          {sendMutation.isPending ? (
            <ActivityIndicator color="#fff" />
          ) : (
            <Text style={styles.sendButtonText}>Envoyer le message</Text>
          )}
        </TouchableOpacity>
      </View>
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
  content: {
    padding: 16,
  },
  title: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 8,
  },
  subtitle: {
    fontSize: 16,
    color: '#6b7280',
    marginBottom: 24,
  },
  section: {
    marginBottom: 24,
  },
  label: {
    fontSize: 14,
    fontWeight: '500',
    color: '#374151',
    marginBottom: 8,
  },
  required: {
    color: '#ef4444',
  },
  doctorCard: {
    flexDirection: 'row',
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    marginBottom: 12,
    borderWidth: 2,
    borderColor: '#e5e7eb',
    alignItems: 'center',
  },
  doctorCardSelected: {
    borderColor: '#3b82f6',
    backgroundColor: '#eff6ff',
  },
  doctorAvatar: {
    width: 50,
    height: 50,
    borderRadius: 25,
    backgroundColor: '#3b82f6',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
  },
  doctorAvatarText: {
    fontSize: 18,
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
    marginBottom: 2,
  },
  doctorSpecialization: {
    fontSize: 14,
    color: '#3b82f6',
    marginBottom: 2,
  },
  doctorEmail: {
    fontSize: 13,
    color: '#6b7280',
  },
  radioContainer: {
    marginLeft: 12,
  },
  radioUnselected: {
    width: 24,
    height: 24,
    borderRadius: 12,
    borderWidth: 2,
    borderColor: '#d1d5db',
  },
  radioSelected: {
    width: 24,
    height: 24,
    borderRadius: 12,
    borderWidth: 2,
    borderColor: '#3b82f6',
    justifyContent: 'center',
    alignItems: 'center',
  },
  radioDot: {
    width: 12,
    height: 12,
    borderRadius: 6,
    backgroundColor: '#3b82f6',
  },
  input: {
    backgroundColor: '#fff',
    borderRadius: 8,
    padding: 12,
    fontSize: 16,
    color: '#111827',
    borderWidth: 1,
    borderColor: '#e5e7eb',
  },
  messageInput: {
    minHeight: 120,
    textAlignVertical: 'top',
  },
  charCount: {
    fontSize: 12,
    color: '#9ca3af',
    textAlign: 'right',
    marginTop: 4,
  },
  sendButton: {
    backgroundColor: '#3b82f6',
    borderRadius: 8,
    padding: 16,
    alignItems: 'center',
    marginTop: 8,
    marginBottom: 32,
  },
  sendButtonDisabled: {
    backgroundColor: '#9ca3af',
  },
  sendButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: 'bold',
  },
});
