import React, { useState } from 'react';
import {
  View,
  Text,
  ScrollView,
  TextInput,
  TouchableOpacity,
  StyleSheet,
  Alert,
  ActivityIndicator,
  Platform,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { familyService } from '../../services/familyService';
import { FamilyMemberData } from '../../types/api.types';
import { QUERY_KEYS } from '../../constants/config';
import { getErrorMessage } from '../../services/apiClient';

type AddFamilyMemberScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'AddFamilyMember'
>;

interface Props {
  navigation: AddFamilyMemberScreenNavigationProp;
}

export default function AddFamilyMemberScreen({ navigation }: Props) {
  const queryClient = useQueryClient();

  const [formData, setFormData] = useState<FamilyMemberData>({
    first_name: '',
    last_name: '',
    relationship: '',
    date_of_birth: '',
    phone: '',
    email: '',
    gender: undefined,
    blood_type: '',
    allergies: '',
    medical_notes: '',
  });

  const [errors, setErrors] = useState<Record<string, string>>({});

  const addMutation = useMutation({
    mutationFn: familyService.addFamilyMember,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: [QUERY_KEYS.FAMILY] });
      Alert.alert('Succès', 'Membre de la famille ajouté avec succès', [
        { text: 'OK', onPress: () => navigation.goBack() },
      ]);
    },
    onError: (error: any) => {
      if (error.response?.data?.errors) {
        setErrors(error.response.data.errors);
      } else {
        Alert.alert('Erreur', getErrorMessage(error));
      }
    },
  });

  const validateForm = (): boolean => {
    const newErrors: Record<string, string> = {};

    if (!formData.first_name.trim()) {
      newErrors.first_name = 'Le prénom est requis';
    }
    if (!formData.last_name.trim()) {
      newErrors.last_name = 'Le nom est requis';
    }
    if (!formData.relationship.trim()) {
      newErrors.relationship = 'La relation est requise';
    }
    if (!formData.date_of_birth) {
      newErrors.date_of_birth = 'La date de naissance est requise';
    } else {
      // Validate date format (YYYY-MM-DD)
      const dateRegex = /^\d{4}-\d{2}-\d{2}$/;
      if (!dateRegex.test(formData.date_of_birth)) {
        newErrors.date_of_birth = 'Format de date invalide (AAAA-MM-JJ)';
      } else {
        const date = new Date(formData.date_of_birth);
        const today = new Date();
        if (date >= today) {
          newErrors.date_of_birth =
            'La date de naissance doit être dans le passé';
        }
      }
    }

    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleSubmit = () => {
    if (validateForm()) {
      // Clean up empty optional fields
      const cleanedData: FamilyMemberData = {
        first_name: formData.first_name.trim(),
        last_name: formData.last_name.trim(),
        relationship: formData.relationship.trim(),
        date_of_birth: formData.date_of_birth,
        ...(formData.phone && { phone: formData.phone.trim() }),
        ...(formData.email && { email: formData.email.trim() }),
        ...(formData.gender && { gender: formData.gender }),
        ...(formData.blood_type && { blood_type: formData.blood_type.trim() }),
        ...(formData.allergies && { allergies: formData.allergies.trim() }),
        ...(formData.medical_notes && {
          medical_notes: formData.medical_notes.trim(),
        }),
      };

      addMutation.mutate(cleanedData);
    }
  };

  const renderInput = (
    label: string,
    key: keyof FamilyMemberData,
    placeholder: string,
    options?: {
      multiline?: boolean;
      keyboardType?: 'default' | 'email-address' | 'phone-pad';
    }
  ) => (
    <View style={styles.inputGroup}>
      <Text style={styles.label}>
        {label}
        {['first_name', 'last_name', 'relationship', 'date_of_birth'].includes(
          key
        ) && <Text style={styles.required}> *</Text>}
      </Text>
      <TextInput
        style={[styles.input, options?.multiline && styles.textArea]}
        placeholder={placeholder}
        value={formData[key] as string}
        onChangeText={(text) => setFormData({ ...formData, [key]: text })}
        placeholderTextColor="#9ca3af"
        multiline={options?.multiline}
        keyboardType={options?.keyboardType}
      />
      {errors[key] && <Text style={styles.errorText}>{errors[key]}</Text>}
    </View>
  );

  const renderGenderPicker = () => (
    <View style={styles.inputGroup}>
      <Text style={styles.label}>Genre</Text>
      <View style={styles.genderContainer}>
        {[
          { value: 'male', label: 'Masculin' },
          { value: 'female', label: 'Féminin' },
          { value: 'other', label: 'Autre' },
        ].map((option) => (
          <TouchableOpacity
            key={option.value}
            style={[
              styles.genderButton,
              formData.gender === option.value && styles.genderButtonActive,
            ]}
            onPress={() =>
              setFormData({
                ...formData,
                gender: option.value as 'male' | 'female' | 'other',
              })
            }
          >
            <Text
              style={[
                styles.genderButtonText,
                formData.gender === option.value &&
                  styles.genderButtonTextActive,
              ]}
            >
              {option.label}
            </Text>
          </TouchableOpacity>
        ))}
      </View>
    </View>
  );

  return (
    <ScrollView style={styles.container}>
      <View style={styles.content}>
        <Text style={styles.title}>Ajouter un membre de la famille</Text>
        <Text style={styles.subtitle}>
          Remplissez les informations du membre de la famille
        </Text>

        {renderInput('Prénom', 'first_name', 'Ex: Marie')}
        {renderInput('Nom', 'last_name', 'Ex: Dupont')}
        {renderInput('Relation', 'relationship', 'Ex: Fille, Fils, Époux(se)')}
        {renderInput(
          'Date de naissance',
          'date_of_birth',
          'AAAA-MM-JJ (Ex: 2015-05-20)'
        )}

        {renderGenderPicker()}

        {renderInput('Téléphone', 'phone', 'Ex: +33 6 12 34 56 78', {
          keyboardType: 'phone-pad',
        })}
        {renderInput('Email', 'email', 'Ex: marie.dupont@example.com', {
          keyboardType: 'email-address',
        })}
        {renderInput('Groupe sanguin', 'blood_type', 'Ex: A+, O-, AB+')}
        {renderInput('Allergies', 'allergies', 'Ex: Pénicilline, Arachides', {
          multiline: true,
        })}
        {renderInput(
          'Notes médicales',
          'medical_notes',
          'Informations médicales importantes',
          { multiline: true }
        )}

        <TouchableOpacity
          style={[styles.submitButton, addMutation.isPending && styles.submitButtonDisabled]}
          onPress={handleSubmit}
          disabled={addMutation.isPending}
        >
          {addMutation.isPending ? (
            <ActivityIndicator color="#fff" />
          ) : (
            <Text style={styles.submitButtonText}>Ajouter le membre</Text>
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
  inputGroup: {
    marginBottom: 20,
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
  input: {
    backgroundColor: '#fff',
    borderRadius: 8,
    padding: 12,
    fontSize: 16,
    color: '#111827',
    borderWidth: 1,
    borderColor: '#e5e7eb',
  },
  textArea: {
    minHeight: 80,
    textAlignVertical: 'top',
  },
  genderContainer: {
    flexDirection: 'row',
    gap: 8,
  },
  genderButton: {
    flex: 1,
    paddingVertical: 12,
    paddingHorizontal: 16,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: '#e5e7eb',
    backgroundColor: '#fff',
    alignItems: 'center',
  },
  genderButtonActive: {
    backgroundColor: '#3b82f6',
    borderColor: '#3b82f6',
  },
  genderButtonText: {
    fontSize: 14,
    color: '#6b7280',
  },
  genderButtonTextActive: {
    color: '#fff',
    fontWeight: '600',
  },
  errorText: {
    fontSize: 12,
    color: '#ef4444',
    marginTop: 4,
  },
  submitButton: {
    backgroundColor: '#3b82f6',
    borderRadius: 8,
    padding: 16,
    alignItems: 'center',
    marginTop: 8,
    marginBottom: 32,
  },
  submitButtonDisabled: {
    backgroundColor: '#9ca3af',
  },
  submitButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: 'bold',
  },
});
