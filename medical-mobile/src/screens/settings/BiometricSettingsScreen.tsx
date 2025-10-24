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
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { biometricService } from '../../services/biometricService';

type BiometricSettingsScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'BiometricSettings'
>;

interface Props {
  navigation: BiometricSettingsScreenNavigationProp;
}

export default function BiometricSettingsScreen({ navigation }: Props) {
  const [isLoading, setIsLoading] = useState(true);
  const [isAvailable, setIsAvailable] = useState(false);
  const [isEnrolled, setIsEnrolled] = useState(false);
  const [isEnabled, setIsEnabled] = useState(false);
  const [biometricType, setBiometricType] = useState('Biom\u00e9trie');

  useEffect(() => {
    checkBiometricStatus();
  }, []);

  const checkBiometricStatus = async () => {
    try {
      const available = await biometricService.isAvailable();
      const enrolled = await biometricService.isEnrolled();
      const enabled = await biometricService.isBiometricEnabled();
      const typeName = await biometricService.getBiometricTypeName();

      setIsAvailable(available);
      setIsEnrolled(enrolled);
      setIsEnabled(enabled);
      setBiometricType(typeName);
    } catch (error) {
      console.error('Error checking biometric status:', error);
      Alert.alert('Erreur', 'Impossible de v\u00e9rifier le support biom\u00e9trique');
    } finally {
      setIsLoading(false);
    }
  };

  const handleToggleBiometric = async (enabled: boolean) => {
    if (enabled) {
      // Test biometric authentication before enabling
      const result = await biometricService.authenticate(
        `Activer ${biometricType}`
      );

      if (result.success) {
        await biometricService.enableBiometric();
        setIsEnabled(true);
        Alert.alert(
          'Activ\u00e9',
          `${biometricType} a \u00e9t\u00e9 activ\u00e9 pour la connexion rapide`
        );
      } else {
        Alert.alert(
          '\u00c9chec',
          result.error || 'Impossible d\'activer l\'authentification biom\u00e9trique'
        );
      }
    } else {
      // Disable biometric
      await biometricService.disableBiometric();
      setIsEnabled(false);
      Alert.alert('D\u00e9sactiv\u00e9', `${biometricType} a \u00e9t\u00e9 d\u00e9sactiv\u00e9`);
    }
  };

  const handleTestBiometric = async () => {
    const result = await biometricService.authenticate(
      `Test ${biometricType}`
    );

    if (result.success) {
      Alert.alert('Succ\u00e8s', `${biometricType} fonctionne correctement!`);
    } else {
      Alert.alert(
        '\u00c9chec',
        result.error || 'L\'authentification a \u00e9chou\u00e9'
      );
    }
  };

  if (isLoading) {
    return (
      <View style={styles.centerContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
      </View>
    );
  }

  // Biometric not available
  if (!isAvailable) {
    return (
      <ScrollView style={styles.container} contentContainerStyle={styles.content}>
        <View style={[styles.card, styles.errorCard]}>
          <Text style={styles.errorIcon}>\u26a0\ufe0f</Text>
          <Text style={styles.errorTitle}>
            Authentification biom\u00e9trique non disponible
          </Text>
          <Text style={styles.errorText}>
            Votre appareil ne supporte pas l'authentification biom\u00e9trique ou
            celle-ci n'est pas configur\u00e9e.
          </Text>
        </View>

        <View style={styles.infoCard}>
          <Text style={styles.infoTitle}>\ud83d\udca1 Comment activer ?</Text>
          <Text style={styles.infoText}>
            1. Acc\u00e9dez aux param\u00e8tres de votre appareil{'\n'}
            2. Recherchez "Touch ID & Code" (iOS) ou "Biom\u00e9trie" (Android){'\n'}
            3. Configurez votre empreinte digitale ou reconnaissance faciale{'\n'}
            4. Revenez dans cette application
          </Text>
        </View>
      </ScrollView>
    );
  }

  // Biometric not enrolled
  if (!isEnrolled) {
    return (
      <ScrollView style={styles.container} contentContainerStyle={styles.content}>
        <View style={[styles.card, styles.warningCard]}>
          <Text style={styles.warningIcon}>\ud83d\udd12</Text>
          <Text style={styles.warningTitle}>
            Biom\u00e9trie non configur\u00e9e
          </Text>
          <Text style={styles.warningText}>
            L'authentification biom\u00e9trique est disponible sur votre appareil,
            mais vous n'avez pas encore enregistr\u00e9 vos donn\u00e9es biom\u00e9triques.
          </Text>
        </View>

        <View style={styles.infoCard}>
          <Text style={styles.infoTitle}>\ud83d\udca1 Configuration</Text>
          <Text style={styles.infoText}>
            Pour utiliser {biometricType}, veuillez d'abord l'activer dans les
            param\u00e8tres de votre appareil et enregistrer vos donn\u00e9es biom\u00e9triques
            (empreinte digitale ou visage).
          </Text>
        </View>
      </ScrollView>
    );
  }

  // Biometric available and enrolled
  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Status Card */}
      <View style={[styles.card, styles.statusCard]}>
        <Text style={styles.statusIcon}>
          {isEnabled ? '\u2705' : '\ud83d\udd13'}
        </Text>
        <Text style={styles.statusTitle}>
          {isEnabled
            ? `${biometricType} activ\u00e9`
            : `${biometricType} d\u00e9sactiv\u00e9`}
        </Text>
        <Text style={styles.statusText}>
          {isEnabled
            ? `Vous pouvez vous connecter rapidement avec ${biometricType}`
            : `Activez ${biometricType} pour une connexion rapide et s\u00e9curis\u00e9e`}
        </Text>
      </View>

      {/* Main Toggle */}
      <View style={styles.card}>
        <View style={styles.settingRow}>
          <View style={styles.settingInfo}>
            <Text style={styles.settingTitle}>
              Activer {biometricType}
            </Text>
            <Text style={styles.settingDescription}>
              Utiliser {biometricType} pour se connecter rapidement
            </Text>
          </View>
          <Switch
            value={isEnabled}
            onValueChange={handleToggleBiometric}
            trackColor={{ false: '#d1d5db', true: '#93c5fd' }}
            thumbColor={isEnabled ? '#3b82f6' : '#f3f4f6'}
          />
        </View>
      </View>

      {/* Test Button */}
      {isEnabled && (
        <TouchableOpacity style={styles.testButton} onPress={handleTestBiometric}>
          <Text style={styles.testButtonText}>
            \ud83d\udc46 Tester {biometricType}
          </Text>
        </TouchableOpacity>
      )}

      {/* Security Info */}
      <View style={styles.infoCard}>
        <Text style={styles.infoTitle}>\ud83d\udd12 S\u00e9curit\u00e9</Text>
        <Text style={styles.infoText}>
          \u2022 {biometricType} utilise le syst\u00e8me de s\u00e9curit\u00e9 de votre appareil{'\n'}
          \u2022 Vos donn\u00e9es biom\u00e9triques restent stock\u00e9es localement{'\n'}
          \u2022 Elles ne sont jamais envoy\u00e9es \u00e0 nos serveurs{'\n'}
          \u2022 Vous pouvez d\u00e9sactiver cette option \u00e0 tout moment
        </Text>
      </View>

      {/* How It Works */}
      <View style={styles.infoCard}>
        <Text style={styles.infoTitle}>\u2753 Comment \u00e7a marche ?</Text>
        <Text style={styles.infoText}>
          1. Vous vous connectez normalement avec votre email et mot de passe{'\n'}
          2. Vous activez {biometricType} dans ce menu{'\n'}
          3. Lors de votre prochaine connexion, utilisez {biometricType}{'\n'}
          4. Vous acc\u00e9dez instantan\u00e9ment \u00e0 votre compte
        </Text>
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
  errorCard: {
    alignItems: 'center',
    borderWidth: 2,
    borderColor: '#ef4444',
  },
  errorIcon: {
    fontSize: 48,
    marginBottom: 12,
  },
  errorTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#dc2626',
    marginBottom: 8,
    textAlign: 'center',
  },
  errorText: {
    fontSize: 14,
    color: '#6b7280',
    textAlign: 'center',
    lineHeight: 20,
  },
  warningCard: {
    alignItems: 'center',
    borderWidth: 2,
    borderColor: '#f59e0b',
  },
  warningIcon: {
    fontSize: 48,
    marginBottom: 12,
  },
  warningTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#d97706',
    marginBottom: 8,
    textAlign: 'center',
  },
  warningText: {
    fontSize: 14,
    color: '#6b7280',
    textAlign: 'center',
    lineHeight: 20,
  },
  settingRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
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
    marginBottom: 16,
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
});
