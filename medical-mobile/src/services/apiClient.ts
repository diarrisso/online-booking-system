import axios, { AxiosError, InternalAxiosRequestConfig } from 'axios';
import { API_BASE_URL, API_TIMEOUT } from '../constants/config';
import { useAuthStore } from '../store/authStore';
import { ApiResponse } from '../types/api.types';

/**
 * Axios instance configured for the medical cabinet API
 */
export const apiClient = axios.create({
  baseURL: API_BASE_URL,
  timeout: API_TIMEOUT,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
});

/**
 * Request interceptor: Add auth token to requests
 */
apiClient.interceptors.request.use(
  (config: InternalAxiosRequestConfig) => {
    const token = useAuthStore.getState().token;

    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }

    return config;
  },
  (error: AxiosError) => {
    return Promise.reject(error);
  }
);

/**
 * Response interceptor: Handle errors globally
 */
apiClient.interceptors.response.use(
  (response) => response,
  async (error: AxiosError<ApiResponse>) => {
    const { response } = error;

    // Handle 401 Unauthorized - token expired or invalid
    if (response?.status === 401) {
      const clearAuth = useAuthStore.getState().clearAuth;
      await clearAuth();
      // Navigation to login will be handled by the navigation container
    }

    // Handle 403 Forbidden
    if (response?.status === 403) {
      console.error('Access forbidden:', response.data);
    }

    // Handle 422 Validation errors
    if (response?.status === 422 && response.data) {
      console.error('Validation errors:', response.data.errors);
    }

    // Handle 500 Server errors
    if (response?.status && response.status >= 500) {
      console.error('Server error:', response.data);
    }

    return Promise.reject(error);
  }
);

/**
 * Helper function to extract error message from API response
 */
export const getErrorMessage = (error: unknown): string => {
  if (axios.isAxiosError(error)) {
    const apiError = error as AxiosError<ApiResponse>;
    return (
      apiError.response?.data?.message ||
      apiError.message ||
      'Une erreur est survenue'
    );
  }
  return 'Une erreur est survenue';
};

/**
 * Helper function to extract validation errors from API response
 */
export const getValidationErrors = (
  error: unknown
): Record<string, string[]> | null => {
  if (axios.isAxiosError(error)) {
    const apiError = error as AxiosError<ApiResponse>;
    return apiError.response?.data?.errors || null;
  }
  return null;
};
