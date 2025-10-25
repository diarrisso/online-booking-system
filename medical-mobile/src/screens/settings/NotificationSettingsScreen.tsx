import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  ScrollView,
  TouchableOpacity,
  StyleSheet,
  Switch,
  Alert,
  ActivityIndicator,
  Platform,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { notificationService } from '../../services/notificationService';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { STORAGE_KEYS } from '../../constants/config';

type NotificationSettingsScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'NotificationSettings'
>;

interface Props {
  navigation: NotificationSettingsScreenNavigationProp;
}

interface NotificationPreferences {
  enabled: boolean;
  appointmentReminders: boolean;
  newDocuments: boolean;
  generalUpdates: boolean;
}

const PREFERENCES_KEY = STORAGE_KEYS.NOTIFICATION_PREFERENCES || '@medical_cabinet:notification_prefs';

export default function NotificationSettingsScreen({ navigation }: Props) {
  const [isLoading, setIsLoading] = useState(true);
  const [pushToken, setPushToken] = useState<string | null>(null);
  const [preferences, setPreferences] = useState<NotificationPreferences>({
    enabled: true,
    appointmentReminders: true,
    newDocuments: true,
    generalUpdates: false,
  });

  useEffect(() => {
    loadPreferences();
    checkPushToken();
  }, []);

  const loadPreferences = async () => {
    try {
      const saved = await AsyncStorage.getItem(PREFERENCES_KEY);
      if (saved) {
        setPreferences(JSON.parse(saved));
      }
    } catch (error) {
      console.error('Error loading notification preferences:', error);
    } finally {
      setIsLoading(false);
    }
  };

  const savePreferences = async (newPrefs: NotificationPreferences) => {
    try {
      await AsyncStorage.setItem(PREFERENCES_KEY, JSON.stringify(newPrefs));
      setPreferences(newPrefs);
    } catch (error) {
      console.error('Error saving notification preferences:', error);
      Alert.alert('Erreur', 'Impossible de sauvegarder les préférences');
    }
  };

  const checkPushToken = async () => {
    const token = await notificationService.registerForPushNotifications();
    setPushToken(token);
  };

  const handleToggleNotifications = async (enabled: boolean) => {
    if (enabled && !pushToken) {
      // Try to register for notifications
      const token = await notificationService.registerForPushNotifications();
      if (!token) {
        Alert.alert(
          'Permissions requises',
          'Veuillez autoriser les notifications dans les paramètres de votre appareil'
        );
        return;
      }
      setPushToken(token);
    }

    const newPrefs = { ...preferences, enabled };
    await savePreferences(newPrefs);
  };

  const handleTogglePreference = async (key: keyof NotificationPreferences) => {
    const newPrefs = { ...preferences, [key]: !preferences[key] };
    await savePreferences(newPrefs);
  };

  const handleTestNotification = async () => {
    if (!preferences.enabled || !pushToken) {
      Alert.alert(
        'Notifications désactivées',
        'Veuillez activer les notifications pour tester'
      );
      return;
    }

    try {
      await notificationService.scheduleNotification(
        'Notification de test',
        'Ceci est une notification de test du Cabinet Médical',
        { seconds: 2 }
      );
      Alert.alert('Test envoyé', 'Vous recevrez une notification dans quelques secondes');
    } catch (error) {
      Alert.alert('Erreur', 'Impossible d\'envoyer la notification de test');
    }
  };

  if (isLoading) {
    return (
      <View style={styles.centerContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
      </View>
    );
  }

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Status Card */}
      <View style={[styles.card, styles.statusCard]}>
        <Text style={styles.statusIcon}>
          {preferences.enabled && pushToken ? '✅' : '⚠️'}
        </Text>
        <Text style={styles.statusTitle}>
          {preferences.enabled && pushToken
            ? 'Notifications activées'
            : 'Notifications désactivées'}
        </Text>
        <Text style={styles.statusText}>
          {preferences.enabled && pushToken
            ? 'Vous recevrez des notifications pour vos rendez-vous et documents.'
            : 'Activez les notifications pour recevoir des rappels importants.'}
        </Text>
      </View>

      {/* Main Toggle */}
      <View style={styles.card}>
        <View style={styles.settingRow}>
          <View style={styles.settingInfo}>
            <Text style={styles.settingTitle}>Activer les notifications</Text>
            <Text style={styles.settingDescription}>
              Recevoir des notifications push sur cet appareil
            </Text>
          </View>
          <Switch
            value={preferences.enabled}
            onValueChange={handleToggleNotifications}
            trackColor={{ false: '#d1d5db', true: '#93c5fd' }}
            thumbColor={preferences.enabled ? '#3b82f6' : '#f3f4f6'}
          />
        </View>
      </View>

      {/* Notification Types */}
      {preferences.enabled && (
        <View style={styles.card}>
          <Text style={styles.cardTitle}>Types de notifications</Text>

          <View style={styles.settingRow}>
            <View style={styles.settingInfo}>
              <Text style={styles.settingTitle}>Rappels de rendez-vous</Text>
              <Text style={styles.settingDescription}>
                Notification 24h avant votre rendez-vous
              </Text>
            </View>
            <Switch
              value={preferences.appointmentReminders}
              onValueChange={() => handleTogglePreference('appointmentReminders')}
              trackColor={{ false: '#d1d5db', true: '#93c5fd' }}
              thumbColor={preferences.appointmentReminders ? '#3b82f6' : '#f3f4f6'}
            />
          </View>

          <View style={styles.separator} />

          <View style={styles.settingRow}>
            <View style={styles.settingInfo}>
              <Text style={styles.settingTitle}>Nouveaux documents</Text>
              <Text style={styles.settingDescription}>
                Notification lors de l'ajout d'un document
              </Text>
            </View>
            <Switch
              value={preferences.newDocuments}
              onValueChange={() => handleTogglePreference('newDocuments')}
              trackColor={{ false: '#d1d5db', true: '#93c5fd' }}
              thumbColor={preferences.newDocuments ? '#3b82f6' : '#f3f4f6'}
            />
          </View>

          <View style={styles.separator} />

          <View style={styles.settingRow}>
            <View style={styles.settingInfo}>
              <Text style={styles.settingTitle}>Actualités du cabinet</Text>
              <Text style={styles.settingDescription}>
                Informations générales et annonces
              </Text>
            </View>
            <Switch
              value={preferences.generalUpdates}
              onValueChange={() => handleTogglePreference('generalUpdates')}
              trackColor={{ false: '#d1d5db', true: '#93c5fd' }}
              thumbColor={preferences.generalUpdates ? '#3b82f6' : '#f3f4f6'}
            />
          </View>
        </View>
      )}

      {/* Test Button */}
      {preferences.enabled && pushToken && (
        <TouchableOpacity style={styles.testButton} onPress={handleTestNotification}>
          <Text style={styles.testButtonText}>📨 Envoyer une notification de test</Text>
        </TouchableOpacity>
      )}

      {/* Info Card */}
      <View style={styles.infoCard}>
        <Text style={styles.infoTitle}>💡 À propos des notifications</Text>
        <Text style={styles.infoText}>
          • Les notifications vous aident à ne jamais manquer un rendez-vous{'\n'}
          • Vous pouvez désactiver les notifications à tout moment{'\n'}
          • Les paramètres système peuvent également bloquer les notifications
        </Text>
      </View>

      {/* Debug Info (only in dev) */}
      {__DEV__ && pushToken && (
        <View style={styles.debugCard}>
          <Text style={styles.debugTitle}>Debug Info</Text>
          <Text style={styles.debugText}>Push Token:</Text>
          <Text style={styles.debugToken} selectable>
            {pushToken}
          </Text>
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
  centerContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
  card: {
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
  statusCard: {
    alignItems: 'center',
    borderWidth: 2,
    borderColor: '#3b82f6',
  },
  statusIcon: {
    fontSize: 48,
    marginBottom: 12,
  },
  statusTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 8,
  },
  statusText: {
    fontSize: 14,
    color: '#6b7280',
    textAlign: 'center',
    lineHeight: 20,
  },
  cardTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 16,
  },
  settingRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 8,
  },
  settingInfo: {
    flex: 1,
    marginRight: 16,
  },
  settingTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#111827',
    marginBottom: 4,
  },
  settingDescription: {
    fontSize: 13,
    color: '#6b7280',
    lineHeight: 18,
  },
  separator: {
    height: 1,
    backgroundColor: '#e5e7eb',
    marginVertical: 12,
  },
  testButton: {
    backgroundColor: '#3b82f6',
    borderRadius: 12,
    padding: 16,
    alignItems: 'center',
    marginBottom: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  testButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: 'bold',
  },
  infoCard: {
    backgroundColor: '#eff6ff',
    borderRadius: 12,
    padding: 20,
    borderWidth: 1,
    borderColor: '#93c5fd',
  },
  infoTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#1e40af',
    marginBottom: 12,
  },
  infoText: {
    fontSize: 14,
    color: '#3b82f6',
    lineHeight: 22,
  },
  debugCard: {
    backgroundColor: '#fef3c7',
    borderRadius: 12,
    padding: 16,
    marginTop: 16,
    borderWidth: 1,
    borderColor: '#fbbf24',
  },
  debugTitle: {
    fontSize: 14,
    fontWeight: 'bold',
    color: '#92400e',
    marginBottom: 8,
  },
  debugText: {
    fontSize: 12,
    color: '#78350f',
    marginBottom: 4,
  },
  debugToken: {
    fontSize: 10,
    color: '#78350f',
    fontFamily: Platform.OS === 'ios' ? 'Courier' : 'monospace',
  },
});
