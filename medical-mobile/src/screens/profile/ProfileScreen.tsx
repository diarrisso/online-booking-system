import React from 'react';
import {
  View,
  Text,
  ScrollView,
  TouchableOpacity,
  StyleSheet,
  Alert,
  ActivityIndicator,
  Platform,
  Image,
} from 'react-native';
import * as ImagePicker from 'expo-image-picker';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { useAuthStore } from '../../store/authStore';
import { profileService } from '../../services/profileService';
import { authService } from '../../services/authService';
import { QUERY_KEYS } from '../../constants/config';
import { getErrorMessage } from '../../services/apiClient';

type ProfileScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'MainTabs'
>;

interface Props {
  navigation: ProfileScreenNavigationProp;
}

export default function ProfileScreen({ navigation }: Props) {
  const { user, patient, clearAuth } = useAuthStore();
  const queryClient = useQueryClient();

  const { data, isLoading } = useQuery({
    queryKey: [QUERY_KEYS.PROFILE],
    queryFn: profileService.getProfile,
    enabled: !!user,
  });

  const uploadPhotoMutation = useMutation({
    mutationFn: profileService.uploadPhoto,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: [QUERY_KEYS.PROFILE] });
      Alert.alert('Succès', 'Photo de profil mise à jour avec succès');
    },
    onError: (error) => {
      Alert.alert('Erreur', getErrorMessage(error));
    },
  });

  const deletePhotoMutation = useMutation({
    mutationFn: profileService.deletePhoto,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: [QUERY_KEYS.PROFILE] });
      Alert.alert('Succès', 'Photo de profil supprimée avec succès');
    },
    onError: (error) => {
      Alert.alert('Erreur', getErrorMessage(error));
    },
  });

  const logoutMutation = useMutation({
    mutationFn: authService.logout,
    onSuccess: async () => {
      await clearAuth();
      // Navigation is automatic through AppNavigator when isAuthenticated changes
    },
    onError: (error) => {
      Alert.alert('Erreur', getErrorMessage(error));
    },
  });

  const handleChangePhoto = async () => {
    // Request permission
    const { status } = await ImagePicker.requestMediaLibraryPermissionsAsync();

    if (status !== 'granted') {
      Alert.alert(
        'Permission requise',
        'Nous avons besoin de la permission pour accéder à votre galerie de photos.'
      );
      return;
    }

    // Pick image
    const result = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ImagePicker.MediaTypeOptions.Images,
      allowsEditing: true,
      aspect: [1, 1],
      quality: 0.8,
    });

    if (!result.canceled && result.assets[0]) {
      uploadPhotoMutation.mutate(result.assets[0].uri);
    }
  };

  const handleDeletePhoto = () => {
    if (Platform.OS === 'web') {
      if (window.confirm('Êtes-vous sûr de vouloir supprimer votre photo de profil ?')) {
        deletePhotoMutation.mutate();
      }
    } else {
      Alert.alert(
        'Supprimer la photo',
        'Êtes-vous sûr de vouloir supprimer votre photo de profil ?',
        [
          { text: 'Annuler', style: 'cancel' },
          {
            text: 'Supprimer',
            style: 'destructive',
            onPress: () => deletePhotoMutation.mutate(),
          },
        ]
      );
    }
  };

  const handleLogout = () => {
    // Use native confirm() for web, Alert.alert() for mobile
    if (Platform.OS === 'web') {
      if (window.confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
        logoutMutation.mutate();
      }
    } else {
      Alert.alert('Déconnexion', 'Êtes-vous sûr de vouloir vous déconnecter ?', [
        { text: 'Annuler', style: 'cancel' },
        {
          text: 'Se déconnecter',
          style: 'destructive',
          onPress: () => logoutMutation.mutate(),
        },
      ]);
    }
  };

  const profileData = data?.data || patient;
  const profilePhotoUrl = profileData?.profile_photo_url || profileData?.profile_photo_path;

  if (isLoading) {
    return (
      <View style={styles.centerContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
      </View>
    );
  }

  return (
    <ScrollView style={styles.container}>
      {/* User Info Card */}
      <View style={styles.card}>
        <View style={styles.avatarContainer}>
          <TouchableOpacity onPress={handleChangePhoto} style={styles.avatarTouchable}>
            {profilePhotoUrl ? (
              <Image source={{ uri: profilePhotoUrl }} style={styles.avatarImage} />
            ) : (
              <View style={styles.avatar}>
                <Text style={styles.avatarText}>
                  {user?.name?.substring(0, 2).toUpperCase() || 'PA'}
                </Text>
              </View>
            )}
            <View style={styles.cameraIconContainer}>
              <Text style={styles.cameraIcon}>📷</Text>
            </View>
          </TouchableOpacity>
        </View>

        <Text style={styles.userName}>{user?.name}</Text>
        <Text style={styles.userEmail}>{user?.email}</Text>

        {/* Photo Actions */}
        <View style={styles.photoActions}>
          <TouchableOpacity
            style={styles.photoActionButton}
            onPress={handleChangePhoto}
            disabled={uploadPhotoMutation.isPending}
          >
            {uploadPhotoMutation.isPending ? (
              <ActivityIndicator size="small" color="#3b82f6" />
            ) : (
              <Text style={styles.photoActionText}>
                {profilePhotoUrl ? 'Changer la photo' : 'Ajouter une photo'}
              </Text>
            )}
          </TouchableOpacity>

          {profilePhotoUrl && (
            <TouchableOpacity
              style={[styles.photoActionButton, styles.deletePhotoButton]}
              onPress={handleDeletePhoto}
              disabled={deletePhotoMutation.isPending}
            >
              {deletePhotoMutation.isPending ? (
                <ActivityIndicator size="small" color="#ef4444" />
              ) : (
                <Text style={[styles.photoActionText, styles.deletePhotoText]}>
                  Supprimer
                </Text>
              )}
            </TouchableOpacity>
          )}
        </View>
      </View>

      {/* Patient Information */}
      <View style={styles.card}>
        <Text style={styles.cardTitle}>Informations personnelles</Text>

        {profileData && (
          <>
            <View style={styles.infoRow}>
              <Text style={styles.infoLabel}>Prénom :</Text>
              <Text style={styles.infoValue}>
                {profileData.first_name || 'Non renseigné'}
              </Text>
            </View>

            <View style={styles.infoRow}>
              <Text style={styles.infoLabel}>Nom :</Text>
              <Text style={styles.infoValue}>
                {profileData.last_name || 'Non renseigné'}
              </Text>
            </View>

            <View style={styles.infoRow}>
              <Text style={styles.infoLabel}>Téléphone :</Text>
              <Text style={styles.infoValue}>{profileData.phone}</Text>
            </View>

            {profileData.date_of_birth && (
              <View style={styles.infoRow}>
                <Text style={styles.infoLabel}>Date de naissance :</Text>
                <Text style={styles.infoValue}>
                  {new Date(profileData.date_of_birth).toLocaleDateString('fr-FR')}
                </Text>
              </View>
            )}

            {profileData.gender && (
              <View style={styles.infoRow}>
                <Text style={styles.infoLabel}>Genre :</Text>
                <Text style={styles.infoValue}>
                  {profileData.gender === 'male'
                    ? 'Masculin'
                    : profileData.gender === 'female'
                    ? 'Féminin'
                    : 'Autre'}
                </Text>
              </View>
            )}

            {profileData.address && (
              <View style={styles.infoRow}>
                <Text style={styles.infoLabel}>Adresse :</Text>
                <Text style={styles.infoValue}>
                  {profileData.address}
                  {profileData.postal_code && `, ${profileData.postal_code}`}
                  {profileData.city && ` ${profileData.city}`}
                </Text>
              </View>
            )}

            {profileData.blood_type && (
              <View style={styles.infoRow}>
                <Text style={styles.infoLabel}>Groupe sanguin :</Text>
                <Text style={styles.infoValue}>{profileData.blood_type}</Text>
              </View>
            )}

            {profileData.allergies && (
              <View style={styles.infoRow}>
                <Text style={styles.infoLabel}>Allergies :</Text>
                <Text style={styles.infoValue}>{profileData.allergies}</Text>
              </View>
            )}
          </>
        )}

        <TouchableOpacity
          style={styles.editButton}
          onPress={() => navigation.navigate('EditProfile')}
        >
          <Text style={styles.editButtonText}>Modifier mon profil</Text>
        </TouchableOpacity>
      </View>

      {/* Settings Section */}
      <View style={styles.card}>
        <Text style={styles.cardTitle}>Paramètres</Text>

        <TouchableOpacity
          style={styles.settingItem}
          onPress={() => navigation.navigate('ChangePassword')}
        >
          <Text style={styles.settingText}>Changer le mot de passe</Text>
          <Text style={styles.chevron}>›</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.settingItem}
          onPress={() => navigation.navigate('NotificationSettings')}
        >
          <Text style={styles.settingText}>Notifications</Text>
          <Text style={styles.chevron}>›</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.settingItem}
          onPress={() => navigation.navigate('BiometricSettings')}
        >
          <Text style={styles.settingText}>Authentification biométrique</Text>
          <Text style={styles.chevron}>›</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.settingItem}
          onPress={() => navigation.navigate('LanguageSettings')}
        >
          <Text style={styles.settingText}>Langue</Text>
          <Text style={styles.chevron}>›</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.settingItem}
          onPress={() => navigation.navigate('ThemeSettings')}
        >
          <Text style={styles.settingText}>Thème</Text>
          <Text style={styles.chevron}>›</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.settingItem}
          onPress={() => navigation.navigate('PrivacySettings')}
        >
          <Text style={styles.settingText}>Confidentialité & RGPD</Text>
          <Text style={styles.chevron}>›</Text>
        </TouchableOpacity>
      </View>

      {/* Logout Button */}
      <TouchableOpacity
        style={styles.logoutButton}
        onPress={handleLogout}
        disabled={logoutMutation.isPending}
      >
        {logoutMutation.isPending ? (
          <ActivityIndicator color="#fff" />
        ) : (
          <Text style={styles.logoutButtonText}>Se déconnecter</Text>
        )}
      </TouchableOpacity>

      <View style={styles.footer}>
        <Text style={styles.footerText}>Version 1.0.0</Text>
        <Text style={styles.footerText}>Cabinet Médical Mobile</Text>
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
  card: {
    backgroundColor: '#fff',
    margin: 16,
    marginBottom: 0,
    borderRadius: 12,
    padding: 20,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 8,
    elevation: 4,
  },
  avatarContainer: {
    alignItems: 'center',
    marginBottom: 16,
  },
  avatarTouchable: {
    position: 'relative',
  },
  avatar: {
    width: 100,
    height: 100,
    borderRadius: 50,
    backgroundColor: '#3b82f6',
    justifyContent: 'center',
    alignItems: 'center',
  },
  avatarImage: {
    width: 100,
    height: 100,
    borderRadius: 50,
  },
  avatarText: {
    fontSize: 36,
    fontWeight: 'bold',
    color: '#fff',
  },
  cameraIconContainer: {
    position: 'absolute',
    bottom: 0,
    right: 0,
    backgroundColor: '#fff',
    borderRadius: 15,
    width: 30,
    height: 30,
    justifyContent: 'center',
    alignItems: 'center',
    borderWidth: 2,
    borderColor: '#3b82f6',
  },
  cameraIcon: {
    fontSize: 16,
  },
  photoActions: {
    flexDirection: 'row',
    marginTop: 16,
    gap: 8,
    justifyContent: 'center',
  },
  photoActionButton: {
    paddingHorizontal: 16,
    paddingVertical: 8,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: '#3b82f6',
    minWidth: 120,
    alignItems: 'center',
  },
  photoActionText: {
    color: '#3b82f6',
    fontSize: 13,
    fontWeight: '500',
  },
  deletePhotoButton: {
    borderColor: '#ef4444',
  },
  deletePhotoText: {
    color: '#ef4444',
  },
  userName: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#111827',
    textAlign: 'center',
  },
  userEmail: {
    fontSize: 14,
    color: '#6b7280',
    textAlign: 'center',
    marginTop: 4,
  },
  cardTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 16,
  },
  infoRow: {
    flexDirection: 'row',
    marginBottom: 12,
  },
  infoLabel: {
    fontSize: 14,
    fontWeight: '500',
    color: '#6b7280',
    width: 140,
  },
  infoValue: {
    fontSize: 14,
    color: '#111827',
    flex: 1,
  },
  editButton: {
    marginTop: 16,
    backgroundColor: '#3b82f6',
    borderRadius: 8,
    padding: 12,
    alignItems: 'center',
  },
  editButtonText: {
    color: '#fff',
    fontSize: 14,
    fontWeight: '600',
  },
  settingItem: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: '#f3f4f6',
  },
  settingText: {
    fontSize: 16,
    color: '#111827',
  },
  settingTextSecondary: {
    fontSize: 14,
    color: '#6b7280',
  },
  chevron: {
    fontSize: 24,
    color: '#9ca3af',
  },
  logoutButton: {
    backgroundColor: '#ef4444',
    margin: 16,
    borderRadius: 8,
    padding: 16,
    alignItems: 'center',
  },
  logoutButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: 'bold',
  },
  footer: {
    padding: 20,
    alignItems: 'center',
  },
  footerText: {
    fontSize: 12,
    color: '#9ca3af',
    marginBottom: 4,
  },
});
