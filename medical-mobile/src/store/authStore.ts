import { create } from 'zustand';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { User, Patient } from '../types/api.types';
import { STORAGE_KEYS } from '../constants/config';

interface AuthState {
  token: string | null;
  user: User | null;
  patient: Patient | null;
  isAuthenticated: boolean;
  isLoading: boolean;

  // Actions
  setAuth: (token: string, user: User, patient: Patient) => Promise<void>;
  clearAuth: () => Promise<void>;
  loadAuth: () => Promise<void>;
  updateUser: (user: User) => Promise<void>;
  updatePatient: (patient: Patient) => Promise<void>;
}

export const useAuthStore = create<AuthState>((set, get) => ({
  token: null,
  user: null,
  patient: null,
  isAuthenticated: false,
  isLoading: true,

  setAuth: async (token: string, user: User, patient: Patient) => {
    try {
      await AsyncStorage.setItem(STORAGE_KEYS.AUTH_TOKEN, token);
      await AsyncStorage.setItem(STORAGE_KEYS.USER_DATA, JSON.stringify(user));
      await AsyncStorage.setItem(STORAGE_KEYS.PATIENT_DATA, JSON.stringify(patient));

      set({
        token,
        user,
        patient,
        isAuthenticated: true,
        isLoading: false,
      });
    } catch (error) {
      console.error('Failed to save auth data:', error);
    }
  },

  clearAuth: async () => {
    try {
      await AsyncStorage.multiRemove([
        STORAGE_KEYS.AUTH_TOKEN,
        STORAGE_KEYS.USER_DATA,
        STORAGE_KEYS.PATIENT_DATA,
      ]);

      set({
        token: null,
        user: null,
        patient: null,
        isAuthenticated: false,
        isLoading: false,
      });
    } catch (error) {
      console.error('Failed to clear auth data:', error);
    }
  },

  loadAuth: async () => {
    try {
      const [token, userData, patientData] = await AsyncStorage.multiGet([
        STORAGE_KEYS.AUTH_TOKEN,
        STORAGE_KEYS.USER_DATA,
        STORAGE_KEYS.PATIENT_DATA,
      ]);

      const tokenValue = token[1];
      const user = userData[1] ? JSON.parse(userData[1]) : null;
      const patient = patientData[1] ? JSON.parse(patientData[1]) : null;

      if (tokenValue && user && patient) {
        set({
          token: tokenValue,
          user,
          patient,
          isAuthenticated: true,
          isLoading: false,
        });
      } else {
        set({ isLoading: false });
      }
    } catch (error) {
      console.error('Failed to load auth data:', error);
      set({ isLoading: false });
    }
  },

  updateUser: async (user: User) => {
    try {
      await AsyncStorage.setItem(STORAGE_KEYS.USER_DATA, JSON.stringify(user));
      set({ user });
    } catch (error) {
      console.error('Failed to update user data:', error);
    }
  },

  updatePatient: async (patient: Patient) => {
    try {
      await AsyncStorage.setItem(STORAGE_KEYS.PATIENT_DATA, JSON.stringify(patient));
      set({ patient });
    } catch (error) {
      console.error('Failed to update patient data:', error);
    }
  },
}));
