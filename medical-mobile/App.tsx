import React, { useEffect, useRef } from 'react';
import { Platform } from 'react-native';
import { StatusBar } from 'expo-status-bar';
import * as Notifications from 'expo-notifications';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { AppNavigator } from './src/navigation/AppNavigator';
import { useAuthStore } from './src/store/authStore';
import { ThemeProvider } from './src/theme/ThemeContext';
import { echoService } from './src/services/echoService';
import { notificationService } from './src/services/notificationService';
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
  const { loadAuth, isAuthenticated, token } = useAuthStore();
  const notificationListener = useRef<Notifications.Subscription>();
  const responseListener = useRef<Notifications.Subscription>();

  // Load authentication state on app start
  useEffect(() => {
    loadAuth();
  }, [loadAuth]);

  // Initialize/disconnect Echo based on authentication state
  useEffect(() => {
    if (isAuthenticated && token) {
      console.log('Initializing Echo WebSocket connection...');
      echoService.initialize();
    } else {
      console.log('Disconnecting Echo WebSocket...');
      echoService.disconnect();
    }

    // Cleanup on unmount
    return () => {
      echoService.disconnect();
    };
  }, [isAuthenticated, token]);

  // Setup push notifications
  useEffect(() => {
    if (isAuthenticated) {
      // Register for push notifications
      notificationService.registerForPushNotifications().then((token) => {
        if (token) {
          console.log('Push notifications registered:', token);
        }
      });

      // Listen for notifications received while app is in foreground
      notificationListener.current = Notifications.addNotificationReceivedListener(
        (notification) => {
          console.log('Notification received:', notification);
        }
      );

      // Listen for user tapping on notifications
      responseListener.current = Notifications.addNotificationResponseReceivedListener(
        (response) => {
          console.log('Notification tapped:', response);
          // Handle navigation based on notification data
          const data = response.notification.request.content.data;
          // TODO: Add navigation logic based on notification type
        }
      );
    }

    // Cleanup
    return () => {
      if (notificationListener.current) {
        Notifications.removeNotificationSubscription(notificationListener.current);
      }
      if (responseListener.current) {
        Notifications.removeNotificationSubscription(responseListener.current);
      }
    };
  }, [isAuthenticated]);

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
