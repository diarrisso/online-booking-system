import axios, { AxiosError, InternalAxiosRequestConfig } from 'axios';
import { Platform } from 'react-native';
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
 * Flag to prevent multiple simultaneous refresh attempts
 */
let isRefreshing = false;
let failedQueue: Array<{
  resolve: (value?: unknown) => void;
  reject: (reason?: any) => void;
}> = [];

const processQueue = (error: any = null) => {
  failedQueue.forEach((prom) => {
    if (error) {
      prom.reject(error);
    } else {
      prom.resolve();
    }
  });

  failedQueue = [];
};

/**
 * Response interceptor: Handle errors globally
 */
apiClient.interceptors.response.use(
  (response) => response,
  async (error: AxiosError<ApiResponse>) => {
    const originalRequest = error.config as InternalAxiosRequestConfig & { _retry?: boolean };
    const { response } = error;

    // Handle 401 Unauthorized - token expired or invalid
    if (response?.status === 401 && originalRequest && !originalRequest._retry) {
      if (isRefreshing) {
        // Token is being refreshed, queue this request
        return new Promise((resolve, reject) => {
          failedQueue.push({ resolve, reject });
        })
          .then(() => {
            return apiClient(originalRequest);
          })
          .catch((err) => {
            return Promise.reject(err);
          });
      }

      originalRequest._retry = true;
      isRefreshing = true;

      try {
        // Try to refresh the token
        const { data } = await apiClient.post<ApiResponse<{ token: string }>>(
          '/refresh-token',
          {
            device_name: Platform.OS === 'ios' ? 'iOS' : 'Android',
          }
        );

        if (data.success && data.data?.token) {
          // Update token in store
          const { token: oldToken, user, patient } = useAuthStore.getState();
          if (user && patient) {
            await useAuthStore.getState().setAuth(data.data.token, user, patient);
          }

          // Update Authorization header for the original request
          originalRequest.headers.Authorization = `Bearer ${data.data.token}`;

          // Process queued requests
          processQueue();

          // Retry the original request
          return apiClient(originalRequest);
        } else {
          throw new Error('Token refresh failed');
        }
      } catch (refreshError) {
        // Refresh failed, clear auth and reject queued requests
        processQueue(refreshError);
        const clearAuth = useAuthStore.getState().clearAuth;
        await clearAuth();
        return Promise.reject(refreshError);
      } finally {
        isRefreshing = false;
      }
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
