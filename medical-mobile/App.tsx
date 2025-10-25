import React, { useEffect } from 'react';
import { Platform } from 'react-native';
import { StatusBar } from 'expo-status-bar';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { AppNavigator } from './src/navigation/AppNavigator';
import { useAuthStore } from './src/store/authStore';
import { ThemeProvider } from './src/theme/ThemeContext';
import './src/i18n'; // Initialize i18n

// Import ToastContainer for web only
let ToastContainer: any = null;
if (Platform.OS === 'web') {
  const { ToastContainer: WebToastContainer } = require('react-toastify');
  require('react-toastify/dist/ReactToastify.css');
  ToastContainer = WebToastContainer;
}

// Create a React Query client
const queryClient = new QueryClient({
  defaultOptions: {
    queries: {
      retry: 2,
      staleTime: 5 * 60 * 1000, // 5 minutes
      refetchOnWindowFocus: false,
    },
  },
});

export default function App() {
  const loadAuth = useAuthStore((state) => state.loadAuth);

  // Load authentication state on app start
  useEffect(() => {
    loadAuth();
  }, [loadAuth]);

  return (
    <ThemeProvider>
      <QueryClientProvider client={queryClient}>
        <StatusBar style="auto" />
        <AppNavigator />
        {Platform.OS === 'web' && ToastContainer && (
          <ToastContainer position="top-right" autoClose={3000} />
        )}
      </QueryClientProvider>
    </ThemeProvider>
  );
}
