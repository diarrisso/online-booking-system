import { Platform, Alert } from 'react-native';
import { toast as webToast } from 'react-toastify';

/**
 * Cross-platform toast/alert helper
 * Uses react-toastify for web, Alert for mobile
 */
export const toast = {
  success: (message: string) => {
    if (Platform.OS === 'web') {
      webToast.success(message);
    } else {
      Alert.alert('Succès', message);
    }
  },

  error: (message: string) => {
    if (Platform.OS === 'web') {
      webToast.error(message);
    } else {
      Alert.alert('Erreur', message);
    }
  },

  info: (message: string) => {
    if (Platform.OS === 'web') {
      webToast.info(message);
    } else {
      Alert.alert('Info', message);
    }
  },

  warning: (message: string) => {
    if (Platform.OS === 'web') {
      webToast.warning(message);
    } else {
      Alert.alert('Attention', message);
    }
  },

  /**
   * Confirmation dialog
   * Returns a Promise<boolean> indicating user choice
   */
  confirm: async (message: string, title?: string): Promise<boolean> => {
    if (Platform.OS === 'web') {
      return window.confirm(message);
    } else {
      return new Promise((resolve) => {
        Alert.alert(title || 'Confirmation', message, [
          { text: 'Annuler', style: 'cancel', onPress: () => resolve(false) },
          { text: 'OK', onPress: () => resolve(true) },
        ]);
      });
    }
  },
};
