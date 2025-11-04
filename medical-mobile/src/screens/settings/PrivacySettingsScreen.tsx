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
  Linking,
  Platform,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { privacyService, PrivacyConsent } from '../../services/privacyService';
import { useAuthStore } from '../../store/authStore';
import { useTheme } from '../../theme/ThemeContext';
import Icon from 'react-native-vector-icons/MaterialCommunityIcons';

type PrivacySettingsScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'PrivacySettings'
>;

interface Props {
  navigation: PrivacySettingsScreenNavigationProp;
}

export default function PrivacySettingsScreen({ navigation }: Props) {
  const { colors } = useTheme();
  const { logout } = useAuthStore();
  const [isLoading, setIsLoading] = useState(true);
  const [consents, setConsents] = useState<PrivacyConsent[]>([]);
  const [isExporting, setIsExporting] = useState(false);
  const [isDeleting, setIsDeleting] = useState(false);

  useEffect(() => {
    loadConsents();
  }, []);

  const loadConsents = async () => {
    try {
      setIsLoading(true);
      const data = await privacyService.getConsents();
      setConsents(data);
    } catch (error) {
      console.error('Error loading consents:', error);
      Alert.alert('Erreur', 'Impossible de charger les consentements');
    } finally {
      setIsLoading(false);
    }
  };

  const handleToggleConsent = async (consentId: number, currentValue: boolean) => {
    try {
      const newValue = !currentValue;
      await privacyService.updateConsent(consentId, newValue);

      // Update local state
      setConsents(prev =>
        prev.map(c =>
          c.id === consentId ? { ...c, granted: newValue, granted_at: new Date().toISOString() } : c
        )
      );

      Alert.alert(
        'Consentement mis à jour',
        newValue ? 'Consentement accordé' : 'Consentement retiré'
      );
    } catch (error) {
      console.error('Error updating consent:', error);
      Alert.alert('Erreur', 'Impossible de mettre à jour le consentement');
    }
  };

  const handleExportData = () => {
    Alert.alert(
      'Exporter mes données',
      'Vous allez recevoir une archive contenant toutes vos données personnelles. Choisissez le format :',
      [
        {
          text: 'Annuler',
          style: 'cancel',
        },
        {
          text: 'JSON',
          onPress: () => requestExport('json'),
        },
        {
          text: 'PDF',
          onPress: () => requestExport('pdf'),
        },
        {
          text: 'ZIP (Complet)',
          onPress: () => requestExport('zip'),
        },
      ]
    );
  };

  const requestExport = async (format: 'json' | 'pdf' | 'zip') => {
    try {
      setIsExporting(true);
      const result = await privacyService.requestDataExport(format);

      Alert.alert(
        'Export en cours',
        `Vos données sont en cours de préparation au format ${format.toUpperCase()}. Vous recevrez un email avec le lien de téléchargement sous 24h.`,
        [
          {
            text: 'OK',
            onPress: () => {
              // Optionally open download URL if immediate
              if (result.download_url) {
                Linking.openURL(result.download_url);
              }
            },
          },
        ]
      );
    } catch (error) {
      console.error('Error requesting data export:', error);
      Alert.alert('Erreur', 'Impossible d\'exporter les données. Veuillez réessayer.');
    } finally {
      setIsExporting(false);
    }
  };

  const handleDeleteAccount = () => {
    Alert.alert(
      '⚠️ Supprimer mon compte',
      'Cette action est IRRÉVERSIBLE. Toutes vos données seront définitivement supprimées :\n\n' +
        '• Informations personnelles\n' +
        '• Historique de rendez-vous\n' +
        '• Documents médicaux\n' +
        '• Messages et communications\n\n' +
        'Êtes-vous absolument sûr(e) de vouloir continuer ?',
      [
        {
          text: 'Annuler',
          style: 'cancel',
        },
        {
          text: 'Confirmer la suppression',
          style: 'destructive',
          onPress: confirmDeletion,
        },
      ]
    );
  };

  const confirmDeletion = () => {
    Alert.prompt(
      'Confirmation finale',
      'Tapez "SUPPRIMER" pour confirmer la suppression définitive de votre compte :',
      [
        {
          text: 'Annuler',
          style: 'cancel',
        },
        {
          text: 'Supprimer',
          style: 'destructive',
          onPress: (text) => {
            if (text?.toUpperCase() === 'SUPPRIMER') {
              executeDeletion();
            } else {
              Alert.alert('Annulé', 'Suppression annulée. Texte de confirmation incorrect.');
            }
          },
        },
      ],
      'plain-text'
    );
  };

  const executeDeletion = async () => {
    try {
      setIsDeleting(true);
      await privacyService.requestAccountDeletion('User requested deletion from mobile app');

      Alert.alert(
        'Compte supprimé',
        'Votre compte et toutes vos données ont été définitivement supprimés. Vous allez être déconnecté.',
        [
          {
            text: 'OK',
            onPress: () => {
              logout();
              navigation.reset({
                index: 0,
                routes: [{ name: 'Login' }],
              });
            },
          },
        ]
      );
    } catch (error) {
      console.error('Error deleting account:', error);
      Alert.alert(
        'Erreur',
        'Impossible de supprimer le compte. Veuillez contacter l\'administration.'
      );
    } finally {
      setIsDeleting(false);
    }
  };

  const openPrivacyPolicy = async () => {
    try {
      const policy = await privacyService.getPrivacyPolicy();
      // Navigate to a WebView or Text screen with policy content
      Alert.alert('Politique de confidentialité', policy.content.substring(0, 500) + '...');
      // TODO: Create dedicated screen for full policy display
    } catch (error) {
      Alert.alert('Erreur', 'Impossible de charger la politique de confidentialité');
    }
  };

  const openDataRetentionPolicy = async () => {
    try {
      const policy = await privacyService.getDataRetentionPolicy();
      Alert.alert('Politique de conservation', policy.content.substring(0, 500) + '...');
      // TODO: Create dedicated screen for full policy display
    } catch (error) {
      Alert.alert('Erreur', 'Impossible de charger la politique de conservation');
    }
  };

  if (isLoading) {
    return (
      <View style={[styles.container, styles.centered, { backgroundColor: colors.background }]}>
        <ActivityIndicator size="large" color={colors.primary} />
        <Text style={[styles.loadingText, { color: colors.text }]}>
          Chargement des paramètres...
        </Text>
      </View>
    );
  }

  return (
    <ScrollView style={[styles.container, { backgroundColor: colors.background }]}>
      {/* Header Info */}
      <View style={[styles.headerCard, { backgroundColor: colors.card }]}>
        <Icon name="shield-check" size={48} color={colors.primary} />
        <Text style={[styles.headerTitle, { color: colors.text }]}>
          Confidentialité & RGPD
        </Text>
        <Text style={[styles.headerSubtitle, { color: colors.textSecondary }]}>
          Gérez vos données personnelles et vos consentements
        </Text>
      </View>

      {/* Consents Section */}
      <View style={styles.section}>
        <View style={[styles.sectionHeader, { backgroundColor: colors.card }]}>
          <Icon name="hand-okay" size={24} color={colors.primary} />
          <Text style={[styles.sectionTitle, { color: colors.text }]}>
            Mes Consentements
          </Text>
        </View>

        {consents.length === 0 ? (
          <View style={[styles.emptyCard, { backgroundColor: colors.card }]}>
            <Text style={[styles.emptyText, { color: colors.textSecondary }]}>
              Aucun consentement à gérer
            </Text>
          </View>
        ) : (
          consents.map((consent) => (
            <View key={consent.id} style={[styles.consentItem, { backgroundColor: colors.card }]}>
              <View style={styles.consentInfo}>
                <Text style={[styles.consentType, { color: colors.text }]}>
                  {consent.type}
                </Text>
                <Text style={[styles.consentDescription, { color: colors.textSecondary }]}>
                  {consent.description}
                </Text>
                {consent.granted_at && (
                  <Text style={[styles.consentDate, { color: colors.textSecondary }]}>
                    Accordé le {new Date(consent.granted_at).toLocaleDateString('fr-FR')}
                  </Text>
                )}
              </View>
              <Switch
                value={consent.granted}
                onValueChange={() => handleToggleConsent(consent.id, consent.granted)}
                trackColor={{ false: colors.border, true: colors.primary }}
                thumbColor={Platform.OS === 'ios' ? undefined : '#ffffff'}
              />
            </View>
          ))
        )}
      </View>

      {/* Data Rights Section */}
      <View style={styles.section}>
        <View style={[styles.sectionHeader, { backgroundColor: colors.card }]}>
          <Icon name="database" size={24} color={colors.primary} />
          <Text style={[styles.sectionTitle, { color: colors.text }]}>
            Mes Droits RGPD
          </Text>
        </View>

        {/* Export Data */}
        <TouchableOpacity
          style={[styles.actionButton, { backgroundColor: colors.card }]}
          onPress={handleExportData}
          disabled={isExporting}
        >
          <View style={styles.actionIconContainer}>
            <Icon name="download" size={24} color={colors.primary} />
          </View>
          <View style={styles.actionContent}>
            <Text style={[styles.actionTitle, { color: colors.text }]}>
              Exporter mes données
            </Text>
            <Text style={[styles.actionDescription, { color: colors.textSecondary }]}>
              Recevoir une copie de toutes vos données (Article 15 RGPD)
            </Text>
          </View>
          {isExporting ? (
            <ActivityIndicator size="small" color={colors.primary} />
          ) : (
            <Icon name="chevron-right" size={24} color={colors.textSecondary} />
          )}
        </TouchableOpacity>

        {/* Delete Account */}
        <TouchableOpacity
          style={[styles.actionButton, styles.dangerButton, { backgroundColor: colors.card }]}
          onPress={handleDeleteAccount}
          disabled={isDeleting}
        >
          <View style={[styles.actionIconContainer, styles.dangerIconContainer]}>
            <Icon name="delete-forever" size={24} color="#EF4444" />
          </View>
          <View style={styles.actionContent}>
            <Text style={[styles.actionTitle, styles.dangerText]}>
              Supprimer mon compte
            </Text>
            <Text style={[styles.actionDescription, { color: colors.textSecondary }]}>
              Suppression définitive de toutes vos données (Article 17 RGPD)
            </Text>
          </View>
          {isDeleting ? (
            <ActivityIndicator size="small" color="#EF4444" />
          ) : (
            <Icon name="chevron-right" size={24} color="#EF4444" />
          )}
        </TouchableOpacity>
      </View>

      {/* Policies Section */}
      <View style={styles.section}>
        <View style={[styles.sectionHeader, { backgroundColor: colors.card }]}>
          <Icon name="file-document" size={24} color={colors.primary} />
          <Text style={[styles.sectionTitle, { color: colors.text }]}>
            Politiques & Documents
          </Text>
        </View>

        <TouchableOpacity
          style={[styles.linkButton, { backgroundColor: colors.card }]}
          onPress={openPrivacyPolicy}
        >
          <Icon name="shield-account" size={20} color={colors.primary} />
          <Text style={[styles.linkText, { color: colors.text }]}>
            Politique de confidentialité
          </Text>
          <Icon name="open-in-new" size={20} color={colors.textSecondary} />
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.linkButton, { backgroundColor: colors.card }]}
          onPress={openDataRetentionPolicy}
        >
          <Icon name="clock-outline" size={20} color={colors.primary} />
          <Text style={[styles.linkText, { color: colors.text }]}>
            Politique de conservation des données
          </Text>
          <Icon name="open-in-new" size={20} color={colors.textSecondary} />
        </TouchableOpacity>
      </View>

      {/* GDPR Info Footer */}
      <View style={[styles.footer, { backgroundColor: colors.card }]}>
        <Icon name="information" size={20} color={colors.primary} />
        <Text style={[styles.footerText, { color: colors.textSecondary }]}>
          Conformément au RGPD (Règlement Général sur la Protection des Données),
          vous disposez d'un droit d'accès, de rectification, de suppression et de
          portabilité de vos données personnelles.
        </Text>
      </View>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
  },
  centered: {
    justifyContent: 'center',
    alignItems: 'center',
  },
  loadingText: {
    marginTop: 16,
    fontSize: 16,
  },
  headerCard: {
    padding: 24,
    margin: 16,
    borderRadius: 12,
    alignItems: 'center',
  },
  headerTitle: {
    fontSize: 24,
    fontWeight: 'bold',
    marginTop: 16,
    textAlign: 'center',
  },
  headerSubtitle: {
    fontSize: 14,
    marginTop: 8,
    textAlign: 'center',
  },
  section: {
    marginBottom: 16,
  },
  sectionHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 16,
    marginHorizontal: 16,
    marginBottom: 8,
    borderRadius: 8,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: '600',
    marginLeft: 12,
  },
  emptyCard: {
    padding: 24,
    marginHorizontal: 16,
    borderRadius: 8,
    alignItems: 'center',
  },
  emptyText: {
    fontSize: 14,
  },
  consentItem: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 16,
    marginHorizontal: 16,
    marginBottom: 8,
    borderRadius: 8,
  },
  consentInfo: {
    flex: 1,
    marginRight: 12,
  },
  consentType: {
    fontSize: 16,
    fontWeight: '600',
    marginBottom: 4,
  },
  consentDescription: {
    fontSize: 14,
    marginBottom: 4,
  },
  consentDate: {
    fontSize: 12,
    fontStyle: 'italic',
  },
  actionButton: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 16,
    marginHorizontal: 16,
    marginBottom: 8,
    borderRadius: 8,
  },
  dangerButton: {
    borderWidth: 1,
    borderColor: '#FEE2E2',
  },
  actionIconContainer: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: '#EFF6FF',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
  },
  dangerIconContainer: {
    backgroundColor: '#FEE2E2',
  },
  actionContent: {
    flex: 1,
  },
  actionTitle: {
    fontSize: 16,
    fontWeight: '600',
    marginBottom: 4,
  },
  dangerText: {
    color: '#EF4444',
  },
  actionDescription: {
    fontSize: 13,
  },
  linkButton: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 16,
    marginHorizontal: 16,
    marginBottom: 8,
    borderRadius: 8,
  },
  linkText: {
    flex: 1,
    fontSize: 15,
    marginLeft: 12,
  },
  footer: {
    flexDirection: 'row',
    padding: 16,
    margin: 16,
    borderRadius: 8,
  },
  footerText: {
    flex: 1,
    fontSize: 12,
    marginLeft: 12,
    lineHeight: 18,
  },
});
