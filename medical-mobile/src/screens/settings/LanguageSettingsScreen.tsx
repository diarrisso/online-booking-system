import React, { useState } from 'react';
import {
  View,
  Text,
  ScrollView,
  TouchableOpacity,
  StyleSheet,
  Alert,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { useTranslation } from 'react-i18next';

type LanguageSettingsScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'LanguageSettings'
>;

interface Props {
  navigation: LanguageSettingsScreenNavigationProp;
}

interface Language {
  code: string;
  name: string;
  nativeName: string;
  flag: string;
}

const LANGUAGES: Language[] = [
  { code: 'fr', name: 'French', nativeName: 'Français', flag: '🇫🇷' },
  { code: 'de', name: 'German', nativeName: 'Deutsch', flag: '🇩🇪' },
  { code: 'en', name: 'English', nativeName: 'English', flag: '🇬🇧' },
];

export default function LanguageSettingsScreen({ navigation }: Props) {
  const { t, i18n } = useTranslation();
  const [selectedLanguage, setSelectedLanguage] = useState(i18n.language);

  const handleLanguageChange = async (languageCode: string) => {
    try {
      await i18n.changeLanguage(languageCode);
      setSelectedLanguage(languageCode);

      const language = LANGUAGES.find(l => l.code === languageCode);
      Alert.alert(
        t('common.success'),
        `${t('settings.language')} : ${language?.nativeName || languageCode}`
      );
    } catch (error) {
      console.error('Error changing language:', error);
      Alert.alert(t('common.error'), 'Failed to change language');
    }
  };

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Current Language Card */}
      <View style={styles.currentLanguageCard}>
        <Text style={styles.currentLanguageIcon}>
          {LANGUAGES.find(l => l.code === selectedLanguage)?.flag || '🌐'}
        </Text>
        <Text style={styles.currentLanguageTitle}>
          {t('settings.language')}
        </Text>
        <Text style={styles.currentLanguageText}>
          {LANGUAGES.find(l => l.code === selectedLanguage)?.nativeName || selectedLanguage}
        </Text>
      </View>

      {/* Language List */}
      <View style={styles.card}>
        <Text style={styles.cardTitle}>
          {t('common.language') || 'Select Language'}
        </Text>

        {LANGUAGES.map((language, index) => (
          <TouchableOpacity
            key={language.code}
            style={[
              styles.languageItem,
              index !== LANGUAGES.length - 1 && styles.languageItemBorder,
              selectedLanguage === language.code && styles.languageItemSelected,
            ]}
            onPress={() => handleLanguageChange(language.code)}
          >
            <View style={styles.languageInfo}>
              <Text style={styles.languageFlag}>{language.flag}</Text>
              <View style={styles.languageTexts}>
                <Text style={styles.languageName}>{language.nativeName}</Text>
                <Text style={styles.languageNameSecondary}>{language.name}</Text>
              </View>
            </View>

            {selectedLanguage === language.code && (
              <Text style={styles.checkmark}>✓</Text>
            )}
          </TouchableOpacity>
        ))}
      </View>

      {/* Info Card */}
      <View style={styles.infoCard}>
        <Text style={styles.infoTitle}>💡 {t('common.info') || 'Information'}</Text>
        <Text style={styles.infoText}>
          • La langue sélectionnée sera appliquée à toute l'application{'\n'}
          • Le changement est immédiat{'\n'}
          • Votre préférence est sauvegardée automatiquement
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
  currentLanguageCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 20,
    marginBottom: 16,
    alignItems: 'center',
    borderWidth: 2,
    borderColor: '#3b82f6',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 2,
  },
  currentLanguageIcon: {
    fontSize: 48,
    marginBottom: 12,
  },
  currentLanguageTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#6b7280',
    marginBottom: 4,
  },
  currentLanguageText: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#111827',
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
  cardTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 16,
  },
  languageItem: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 16,
  },
  languageItemBorder: {
    borderBottomWidth: 1,
    borderBottomColor: '#e5e7eb',
  },
  languageItemSelected: {
    backgroundColor: '#eff6ff',
    marginHorizontal: -20,
    paddingHorizontal: 20,
    borderRadius: 8,
  },
  languageInfo: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
  },
  languageFlag: {
    fontSize: 32,
    marginRight: 16,
  },
  languageTexts: {
    flex: 1,
  },
  languageName: {
    fontSize: 16,
    fontWeight: '600',
    color: '#111827',
    marginBottom: 2,
  },
  languageNameSecondary: {
    fontSize: 14,
    color: '#6b7280',
  },
  checkmark: {
    fontSize: 24,
    color: '#3b82f6',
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
});
