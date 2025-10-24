import { biometricService } from '../biometricService';
import * as LocalAuthentication from 'expo-local-authentication';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { STORAGE_KEYS } from '../../constants/config';

jest.mock('expo-local-authentication');
jest.mock('@react-native-async-storage/async-storage');

describe('biometricService', () => {
  beforeEach(() => {
    jest.clearAllMocks();
  });

  describe('isAvailable', () => {
    it('should return true when biometric hardware is available', async () => {
      (LocalAuthentication.hasHardwareAsync as jest.Mock).mockResolvedValueOnce(
        true
      );

      const result = await biometricService.isAvailable();

      expect(result).toBe(true);
      expect(LocalAuthentication.hasHardwareAsync).toHaveBeenCalledTimes(1);
    });

    it('should return false when biometric hardware is not available', async () => {
      (LocalAuthentication.hasHardwareAsync as jest.Mock).mockResolvedValueOnce(
        false
      );

      const result = await biometricService.isAvailable();

      expect(result).toBe(false);
    });

    it('should return false on error', async () => {
      (LocalAuthentication.hasHardwareAsync as jest.Mock).mockRejectedValueOnce(
        new Error('Hardware check failed')
      );

      const result = await biometricService.isAvailable();

      expect(result).toBe(false);
    });
  });

  describe('isEnrolled', () => {
    it('should return true when biometric is enrolled', async () => {
      (LocalAuthentication.isEnrolledAsync as jest.Mock).mockResolvedValueOnce(
        true
      );

      const result = await biometricService.isEnrolled();

      expect(result).toBe(true);
    });

    it('should return false when biometric is not enrolled', async () => {
      (LocalAuthentication.isEnrolledAsync as jest.Mock).mockResolvedValueOnce(
        false
      );

      const result = await biometricService.isEnrolled();

      expect(result).toBe(false);
    });
  });

  describe('getSupportedTypes', () => {
    it('should return array of supported authentication types', async () => {
      const supportedTypes = [
        LocalAuthentication.AuthenticationType.FINGERPRINT,
        LocalAuthentication.AuthenticationType.FACIAL_RECOGNITION,
      ];

      (
        LocalAuthentication.supportedAuthenticationTypesAsync as jest.Mock
      ).mockResolvedValueOnce(supportedTypes);

      const result = await biometricService.getSupportedTypes();

      expect(result).toEqual(supportedTypes);
    });

    it('should return empty array on error', async () => {
      (
        LocalAuthentication.supportedAuthenticationTypesAsync as jest.Mock
      ).mockRejectedValueOnce(new Error('Failed to get types'));

      const result = await biometricService.getSupportedTypes();

      expect(result).toEqual([]);
    });
  });

  describe('getBiometricTypeName', () => {
    it('should return "Face ID" for facial recognition', async () => {
      (
        LocalAuthentication.supportedAuthenticationTypesAsync as jest.Mock
      ).mockResolvedValueOnce([
        LocalAuthentication.AuthenticationType.FACIAL_RECOGNITION,
      ]);

      const result = await biometricService.getBiometricTypeName();

      expect(result).toBe('Face ID');
    });

    it('should return "Touch ID" for fingerprint', async () => {
      (
        LocalAuthentication.supportedAuthenticationTypesAsync as jest.Mock
      ).mockResolvedValueOnce([
        LocalAuthentication.AuthenticationType.FINGERPRINT,
      ]);

      const result = await biometricService.getBiometricTypeName();

      expect(result).toBe('Touch ID');
    });

    it('should return "Iris Recognition" for iris', async () => {
      (
        LocalAuthentication.supportedAuthenticationTypesAsync as jest.Mock
      ).mockResolvedValueOnce([LocalAuthentication.AuthenticationType.IRIS]);

      const result = await biometricService.getBiometricTypeName();

      expect(result).toBe('Iris Recognition');
    });

    it('should return "Biometric" as default', async () => {
      (
        LocalAuthentication.supportedAuthenticationTypesAsync as jest.Mock
      ).mockResolvedValueOnce([]);

      const result = await biometricService.getBiometricTypeName();

      expect(result).toBe('Biometric');
    });
  });

  describe('authenticate', () => {
    it('should return success on successful authentication', async () => {
      (
        LocalAuthentication.supportedAuthenticationTypesAsync as jest.Mock
      ).mockResolvedValueOnce([
        LocalAuthentication.AuthenticationType.FINGERPRINT,
      ]);

      (LocalAuthentication.authenticateAsync as jest.Mock).mockResolvedValueOnce({
        success: true,
      });

      const result = await biometricService.authenticate('Test prompt');

      expect(result.success).toBe(true);
      expect(LocalAuthentication.authenticateAsync).toHaveBeenCalledWith({
        promptMessage: 'Test prompt',
        cancelLabel: 'Annuler',
        disableDeviceFallback: false,
        fallbackLabel: 'Utiliser le code',
      });
    });

    it('should return error on failed authentication', async () => {
      (
        LocalAuthentication.supportedAuthenticationTypesAsync as jest.Mock
      ).mockResolvedValueOnce([
        LocalAuthentication.AuthenticationType.FINGERPRINT,
      ]);

      (LocalAuthentication.authenticateAsync as jest.Mock).mockResolvedValueOnce({
        success: false,
        error: 'Authentication failed',
      });

      const result = await biometricService.authenticate();

      expect(result.success).toBe(false);
      expect(result.error).toBe('Authentication failed');
    });

    it('should handle exceptions', async () => {
      (
        LocalAuthentication.supportedAuthenticationTypesAsync as jest.Mock
      ).mockResolvedValueOnce([
        LocalAuthentication.AuthenticationType.FINGERPRINT,
      ]);

      (LocalAuthentication.authenticateAsync as jest.Mock).mockRejectedValueOnce(
        new Error('Biometric error')
      );

      const result = await biometricService.authenticate();

      expect(result.success).toBe(false);
      expect(result.error).toContain('Erreur');
    });
  });

  describe('isBiometricEnabled', () => {
    it('should return true when biometric is enabled', async () => {
      (AsyncStorage.getItem as jest.Mock).mockResolvedValueOnce('true');

      const result = await biometricService.isBiometricEnabled();

      expect(result).toBe(true);
      expect(AsyncStorage.getItem).toHaveBeenCalledWith(
        STORAGE_KEYS.BIOMETRIC_ENABLED
      );
    });

    it('should return false when biometric is disabled', async () => {
      (AsyncStorage.getItem as jest.Mock).mockResolvedValueOnce('false');

      const result = await biometricService.isBiometricEnabled();

      expect(result).toBe(false);
    });

    it('should return false when value is not set', async () => {
      (AsyncStorage.getItem as jest.Mock).mockResolvedValueOnce(null);

      const result = await biometricService.isBiometricEnabled();

      expect(result).toBe(false);
    });
  });

  describe('enableBiometric', () => {
    it('should save enabled state to AsyncStorage', async () => {
      await biometricService.enableBiometric();

      expect(AsyncStorage.setItem).toHaveBeenCalledWith(
        STORAGE_KEYS.BIOMETRIC_ENABLED,
        'true'
      );
    });
  });

  describe('disableBiometric', () => {
    it('should save disabled state to AsyncStorage', async () => {
      await biometricService.disableBiometric();

      expect(AsyncStorage.setItem).toHaveBeenCalledWith(
        STORAGE_KEYS.BIOMETRIC_ENABLED,
        'false'
      );
    });
  });

  describe('canUseBiometric', () => {
    it('should return true when all conditions are met', async () => {
      (LocalAuthentication.hasHardwareAsync as jest.Mock).mockResolvedValueOnce(
        true
      );
      (LocalAuthentication.isEnrolledAsync as jest.Mock).mockResolvedValueOnce(
        true
      );
      (AsyncStorage.getItem as jest.Mock).mockResolvedValueOnce('true');

      const result = await biometricService.canUseBiometric();

      expect(result).toBe(true);
    });

    it('should return false when hardware is not available', async () => {
      (LocalAuthentication.hasHardwareAsync as jest.Mock).mockResolvedValueOnce(
        false
      );
      (LocalAuthentication.isEnrolledAsync as jest.Mock).mockResolvedValueOnce(
        true
      );
      (AsyncStorage.getItem as jest.Mock).mockResolvedValueOnce('true');

      const result = await biometricService.canUseBiometric();

      expect(result).toBe(false);
    });

    it('should return false when not enrolled', async () => {
      (LocalAuthentication.hasHardwareAsync as jest.Mock).mockResolvedValueOnce(
        true
      );
      (LocalAuthentication.isEnrolledAsync as jest.Mock).mockResolvedValueOnce(
        false
      );
      (AsyncStorage.getItem as jest.Mock).mockResolvedValueOnce('true');

      const result = await biometricService.canUseBiometric();

      expect(result).toBe(false);
    });

    it('should return false when not enabled by user', async () => {
      (LocalAuthentication.hasHardwareAsync as jest.Mock).mockResolvedValueOnce(
        true
      );
      (LocalAuthentication.isEnrolledAsync as jest.Mock).mockResolvedValueOnce(
        true
      );
      (AsyncStorage.getItem as jest.Mock).mockResolvedValueOnce('false');

      const result = await biometricService.canUseBiometric();

      expect(result).toBe(false);
    });
  });
});
