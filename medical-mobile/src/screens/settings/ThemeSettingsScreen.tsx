import React from 'react';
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
import { useTheme } from '../../theme/ThemeContext';
import { ThemeMode } from '../../theme/colors';

type ThemeSettingsScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'ThemeSettings'
>;

interface Props {
  navigation: ThemeSettingsScreenNavigationProp;
}

interface ThemeOption {
  mode: ThemeMode;
  name: string;
  description: string;
  icon: string;
}

const THEME_OPTIONS: ThemeOption[] = [
  {
    mode: 'light',
    name: 'Mode clair',
    description: 'Thème lumineux pour la journée',
    icon: '☀️',
  },
  {
    mode: 'dark',
    name: 'Mode sombre',
    description: 'Thème sombre pour réduire la fatigue oculaire',
    icon: '🌙',
  },
  {
    mode: 'system',
    name: 'Automatique',
    description: 'Suit les paramètres de votre appareil',
    icon: '📱',
  },
];

export default function ThemeSettingsScreen({ navigation }: Props) {
  const { theme, themeMode, isDark, setThemeMode } = useTheme();

  const handleThemeChange = async (mode: ThemeMode) => {
    try {
      await setThemeMode(mode);
      const option = THEME_OPTIONS.find(o => o.mode === mode);
      Alert.alert('Thème modifié', `Thème : ${option?.name || mode}`);
    } catch (error) {
      console.error('Error changing theme:', error);
      Alert.alert('Erreur', 'Impossible de changer le thème');
    }
  };

  return (
    <ScrollView
      style={[styles.container, { backgroundColor: theme.background }]}
      contentContainerStyle={styles.content}
    >
      {/* Current Theme Card */}
      <View style={[styles.currentThemeCard, { backgroundColor: theme.card, borderColor: theme.primary }]}>
        <Text style={styles.currentThemeIcon}>
          {THEME_OPTIONS.find(o => o.mode === themeMode)?.icon || '🎨'}
        </Text>
        <Text style={[styles.currentThemeTitle, { color: theme.textSecondary }]}>
          Thème actuel
        </Text>
        <Text style={[styles.currentThemeText, { color: theme.text }]}>
          {THEME_OPTIONS.find(o => o.mode === themeMode)?.name || themeMode}
        </Text>
        {isDark && (
          <View style={[styles.badge, { backgroundColor: theme.primary }]}>
            <Text style={styles.badgeText}>Mode sombre actif</Text>
          </View>
        )}
      </View>

      {/* Theme Options */}
      <View style={[styles.card, { backgroundColor: theme.card }]}>
        <Text style={[styles.cardTitle, { color: theme.text }]}>
          Choisir un thème
        </Text>

        {THEME_OPTIONS.map((option, index) => (
          <TouchableOpacity
            key={option.mode}
            style={[
              styles.themeOption,
              index !== THEME_OPTIONS.length - 1 && { borderBottomWidth: 1, borderBottomColor: theme.border },
              themeMode === option.mode && { backgroundColor: isDark ? theme.surfaceSecondary : theme.infoLight },
            ]}
            onPress={() => handleThemeChange(option.mode)}
          >
            <View style={styles.themeInfo}>
              <Text style={styles.themeIcon}>{option.icon}</Text>
              <View style={styles.themeTexts}>
                <Text style={[styles.themeName, { color: theme.text }]}>
                  {option.name}
                </Text>
                <Text style={[styles.themeDescription, { color: theme.textSecondary }]}>
                  {option.description}
                </Text>
              </View>
            </View>

            {themeMode === option.mode && (
              <Text style={[styles.checkmark, { color: theme.primary }]}>✓</Text>
            )}
          </TouchableOpacity>
        ))}
      </View>

      {/* Preview Card */}
      <View style={[styles.card, { backgroundColor: theme.card }]}>
        <Text style={[styles.cardTitle, { color: theme.text }]}>
          Aperçu
        </Text>

        <View style={[styles.previewContainer, { backgroundColor: theme.background }]}>
          <View style={[styles.previewCard, { backgroundColor: theme.surface }]}>
            <Text style={[styles.previewTitle, { color: theme.text }]}>
              Titre du contenu
            </Text>
            <Text style={[styles.previewText, { color: theme.textSecondary }]}>
              Ceci est un exemple de texte dans le thème sélectionné.
            </Text>
            <View style={[styles.previewButton, { backgroundColor: theme.primary }]}>
              <Text style={styles.previewButtonText}>Bouton</Text>
            </View>
          </View>
        </View>
      </View>

      {/* Benefits Card */}
      <View style={[styles.infoCard, { backgroundColor: isDark ? theme.infoLight : theme.infoLight, borderColor: theme.border }]}>
        <Text style={[styles.infoTitle, { color: theme.primary }]}>
          💡 Avantages du mode sombre
        </Text>
        <Text style={[styles.infoText, { color: isDark ? theme.textSecondary : theme.primary }]}>
          • Réduit la fatigue oculaire dans les environnements sombres{'\n'}
          • Économise la batterie sur les écrans OLED{'\n'}
          • Améliore la lisibilité la nuit{'\n'}
          • Plus confortable pour les yeux sensibles
        </Text>
      </View>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
  },
  content: {
    padding: 16,
    paddingBottom: 32,
  },
  currentThemeCard: {
    borderRadius: 12,
    padding: 20,
    marginBottom: 16,
    alignItems: 'center',
    borderWidth: 2,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 2,
  },
  currentThemeIcon: {
    fontSize: 48,
    marginBottom: 12,
  },
  currentThemeTitle: {
    fontSize: 16,
    fontWeight: '600',
    marginBottom: 4,
  },
  currentThemeText: {
    fontSize: 20,
    fontWeight: 'bold',
  },
  badge: {
    marginTop: 12,
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderRadius: 16,
  },
  badgeText: {
    color: '#fff',
    fontSize: 12,
    fontWeight: '600',
  },
  card: {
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
    marginBottom: 16,
  },
  themeOption: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 16,
    paddingHorizontal: 12,
    borderRadius: 8,
  },
  themeInfo: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
  },
  themeIcon: {
    fontSize: 32,
    marginRight: 16,
  },
  themeTexts: {
    flex: 1,
  },
  themeName: {
    fontSize: 16,
    fontWeight: '600',
    marginBottom: 2,
  },
  themeDescription: {
    fontSize: 14,
  },
  checkmark: {
    fontSize: 24,
    fontWeight: 'bold',
  },
  previewContainer: {
    borderRadius: 8,
    padding: 16,
  },
  previewCard: {
    borderRadius: 8,
    padding: 16,
  },
  previewTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    marginBottom: 8,
  },
  previewText: {
    fontSize: 14,
    marginBottom: 16,
    lineHeight: 20,
  },
  previewButton: {
    borderRadius: 8,
    padding: 12,
    alignItems: 'center',
  },
  previewButtonText: {
    color: '#fff',
    fontSize: 14,
    fontWeight: '600',
  },
  infoCard: {
    borderRadius: 12,
    padding: 20,
    borderWidth: 1,
  },
  infoTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    marginBottom: 12,
  },
  infoText: {
    fontSize: 14,
    lineHeight: 22,
  },
});
