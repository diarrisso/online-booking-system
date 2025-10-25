import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  TextInput,
  ScrollView,
  TouchableOpacity,
  StyleSheet,
  Alert,
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { profileService, UpdateProfileData } from '../../services/profileService';
import { useAuthStore } from '../../store/authStore';
import { QUERY_KEYS } from '../../constants/config';
import { getErrorMessage, getValidationErrors } from '../../services/apiClient';

type EditProfileScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'EditProfile'
>;

interface Props {
  navigation: EditProfileScreenNavigationProp;
}

export default function EditProfileScreen({ navigation }: Props) {
  const queryClient = useQueryClient();
  const { patient, updatePatient } = useAuthStore();

  const [formData, setFormData] = useState<UpdateProfileData>({
    first_name: patient?.first_name || '',
    last_name: patient?.last_name || '',
    phone: patient?.phone || '',
    date_of_birth: patient?.date_of_birth || '',
    gender: patient?.gender || undefined,
    address: patient?.address || '',
    city: patient?.city || '',
    postal_code: patient?.postal_code || '',
    country: patient?.country || '',
    blood_type: patient?.blood_type || '',
    allergies: patient?.allergies || '',
  });

  const updateProfileMutation = useMutation({
    mutationFn: profileService.updateProfile,
    onSuccess: async (response) => {
      if (response.data) {
        await updatePatient(response.data);
        queryClient.invalidateQueries({ queryKey: [QUERY_KEYS.PROFILE] });

        // Use native alert for web, Alert.alert for mobile
        if (Platform.OS === 'web') {
          window.alert('Votre profil a été mis à jour avec succès');
          navigation.goBack();
        } else {
          Alert.alert('Succès', 'Votre profil a été mis à jour avec succès', [
            {
              text: 'OK',
              onPress: () => navigation.goBack(),
            },
          ]);
        }
      }
    },
    onError: (error: any) => {
      const validationErrors = getValidationErrors(error);
      const errorMessage = validationErrors
        ? Object.values(validationErrors).flat().join('\n')
        : getErrorMessage(error);

      // Use native alert for web, Alert.alert for mobile
      if (Platform.OS === 'web') {
        window.alert(errorMessage);
      } else {
        const title = validationErrors ? 'Erreur de validation' : 'Erreur';
        Alert.alert(title, errorMessage);
      }
    },
  });

  const updateField = (field: keyof UpdateProfileData, value: string) => {
    setFormData((prev) => ({ ...prev, [field]: value }));
  };

  const handleSave = () => {
    if (!formData.first_name?.trim() || !formData.last_name?.trim()) {
      if (Platform.OS === 'web') {
        window.alert('Le prénom et le nom sont obligatoires');
      } else {
        Alert.alert('Erreur', 'Le prénom et le nom sont obligatoires');
      }
      return;
    }

    if (!formData.phone?.trim()) {
      if (Platform.OS === 'web') {
        window.alert('Le numéro de téléphone est obligatoire');
      } else {
        Alert.alert('Erreur', 'Le numéro de téléphone est obligatoire');
      }
      return;
    }

    updateProfileMutation.mutate(formData);
  };

  return (
    <KeyboardAvoidingView
      behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
      style={styles.container}
    >
      <ScrollView
        contentContainerStyle={styles.content}
        keyboardShouldPersistTaps="handled"
      >
        {/* Personal Information */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Informations personnelles</Text>

          <View style={styles.inputContainer}>
            <Text style={styles.label}>Prénom *</Text>
            <TextInput
              style={styles.input}
              placeholder="Votre prénom"
              value={formData.first_name}
              onChangeText={(value) => updateField('first_name', value)}
              autoCapitalize="words"
              editable={!updateProfileMutation.isPending}
            />
          </View>

          <View style={styles.inputContainer}>
            <Text style={styles.label}>Nom *</Text>
            <TextInput
              style={styles.input}
              placeholder="Votre nom"
              value={formData.last_name}
              onChangeText={(value) => updateField('last_name', value)}
              autoCapitalize="words"
              editable={!updateProfileMutation.isPending}
            />
          </View>

          <View style={styles.inputContainer}>
            <Text style={styles.label}>Téléphone *</Text>
            <TextInput
              style={styles.input}
              placeholder="+33 6 12 34 56 78"
              value={formData.phone}
              onChangeText={(value) => updateField('phone', value)}
              keyboardType="phone-pad"
              editable={!updateProfileMutation.isPending}
            />
          </View>

          <View style={styles.inputContainer}>
            <Text style={styles.label}>Date de naissance</Text>
            <TextInput
              style={styles.input}
              placeholder="AAAA-MM-JJ"
              value={formData.date_of_birth}
              onChangeText={(value) => updateField('date_of_birth', value)}
              editable={!updateProfileMutation.isPending}
            />
            <Text style={styles.hint}>Format: AAAA-MM-JJ (ex: 1990-01-15)</Text>
          </View>

          <View style={styles.inputContainer}>
            <Text style={styles.label}>Genre</Text>
            <View style={styles.genderContainer}>
              {['male', 'female', 'other'].map((gender) => (
                <TouchableOpacity
                  key={gender}
                  style={[
                    styles.genderButton,
                    formData.gender === gender && styles.genderButtonActive,
                  ]}
                  onPress={() =>
                    updateField('gender', gender as 'male' | 'female' | 'other')
                  }
                  disabled={updateProfileMutation.isPending}
                >
                  <Text
                    style={[
                      styles.genderButtonText,
                      formData.gender === gender && styles.genderButtonTextActive,
                    ]}
                  >
                    {gender === 'male'
                      ? 'Masculin'
                      : gender === 'female'
                      ? 'Féminin'
                      : 'Autre'}
                  </Text>
                </TouchableOpacity>
              ))}
            </View>
          </View>
        </View>

        {/* Address */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Adresse</Text>

          <View style={styles.inputContainer}>
            <Text style={styles.label}>Adresse</Text>
            <TextInput
              style={styles.input}
              placeholder="123 Rue de la Paix"
              value={formData.address}
              onChangeText={(value) => updateField('address', value)}
              editable={!updateProfileMutation.isPending}
            />
          </View>

          <View style={styles.row}>
            <View style={[styles.inputContainer, styles.flex1]}>
              <Text style={styles.label}>Code postal</Text>
              <TextInput
                style={styles.input}
                placeholder="75001"
                value={formData.postal_code}
                onChangeText={(value) => updateField('postal_code', value)}
                keyboardType="numeric"
                editable={!updateProfileMutation.isPending}
              />
            </View>

            <View style={[styles.inputContainer, styles.flex2]}>
              <Text style={styles.label}>Ville</Text>
              <TextInput
                style={styles.input}
                placeholder="Paris"
                value={formData.city}
                onChangeText={(value) => updateField('city', value)}
                autoCapitalize="words"
                editable={!updateProfileMutation.isPending}
              />
            </View>
          </View>

          <View style={styles.inputContainer}>
            <Text style={styles.label}>Pays</Text>
            <TextInput
              style={styles.input}
              placeholder="France"
              value={formData.country}
              onChangeText={(value) => updateField('country', value)}
              autoCapitalize="words"
              editable={!updateProfileMutation.isPending}
            />
          </View>
        </View>

        {/* Medical Information */}
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>Informations médicales</Text>

          <View style={styles.inputContainer}>
            <Text style={styles.label}>Groupe sanguin</Text>
            <TextInput
              style={styles.input}
              placeholder="A+"
              value={formData.blood_type}
              onChangeText={(value) => updateField('blood_type', value)}
              autoCapitalize="characters"
              editable={!updateProfileMutation.isPending}
            />
            <Text style={styles.hint}>Ex: A+, O-, B+, AB+</Text>
          </View>

          <View style={styles.inputContainer}>
            <Text style={styles.label}>Allergies</Text>
            <TextInput
              style={[styles.input, styles.textArea]}
              placeholder="Décrivez vos allergies..."
              value={formData.allergies}
              onChangeText={(value) => updateField('allergies', value)}
              multiline
              numberOfLines={4}
              textAlignVertical="top"
              editable={!updateProfileMutation.isPending}
            />
            <Text style={styles.hint}>
              Ex: Pénicilline, Arachides, Pollen, etc.
            </Text>
          </View>
        </View>

        {/* Save Button */}
        <View style={styles.buttonContainer}>
          <TouchableOpacity
            style={[
              styles.saveButton,
              updateProfileMutation.isPending && styles.saveButtonDisabled,
            ]}
            onPress={handleSave}
            disabled={updateProfileMutation.isPending}
          >
            {updateProfileMutation.isPending ? (
              <ActivityIndicator color="#fff" />
            ) : (
              <Text style={styles.saveButtonText}>Enregistrer les modifications</Text>
            )}
          </TouchableOpacity>

          <TouchableOpacity
            style={styles.cancelButton}
            onPress={() => navigation.goBack()}
            disabled={updateProfileMutation.isPending}
          >
            <Text style={styles.cancelButtonText}>Annuler</Text>
          </TouchableOpacity>
        </View>
      </ScrollView>
    </KeyboardAvoidingView>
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
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 20,
    marginBottom: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 2,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 16,
  },
  inputContainer: {
    marginBottom: 16,
  },
  label: {
    fontSize: 14,
    fontWeight: '600',
    color: '#374151',
    marginBottom: 8,
  },
  input: {
    borderWidth: 1,
    borderColor: '#d1d5db',
    borderRadius: 8,
    padding: 12,
    fontSize: 16,
    backgroundColor: '#fff',
    color: '#111827',
  },
  textArea: {
    minHeight: 100,
  },
  hint: {
    fontSize: 12,
    color: '#9ca3af',
    marginTop: 4,
  },
  row: {
    flexDirection: 'row',
    gap: 12,
  },
  flex1: {
    flex: 1,
  },
  flex2: {
    flex: 2,
  },
  genderContainer: {
    flexDirection: 'row',
    gap: 12,
  },
  genderButton: {
    flex: 1,
    paddingVertical: 12,
    paddingHorizontal: 16,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: '#d1d5db',
    backgroundColor: '#fff',
    alignItems: 'center',
  },
  genderButtonActive: {
    backgroundColor: '#3b82f6',
    borderColor: '#3b82f6',
  },
  genderButtonText: {
    fontSize: 14,
    fontWeight: '600',
    color: '#374151',
  },
  genderButtonTextActive: {
    color: '#fff',
  },
  buttonContainer: {
    marginTop: 8,
  },
  saveButton: {
    backgroundColor: '#10b981',
    borderRadius: 12,
    padding: 16,
    alignItems: 'center',
    marginBottom: 12,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  saveButtonDisabled: {
    backgroundColor: '#9ca3af',
  },
  saveButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: 'bold',
  },
  cancelButton: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    alignItems: 'center',
    borderWidth: 1,
    borderColor: '#d1d5db',
  },
  cancelButtonText: {
    color: '#374151',
    fontSize: 16,
    fontWeight: '600',
  },
});
