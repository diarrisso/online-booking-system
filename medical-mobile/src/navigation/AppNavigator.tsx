import React from 'react';
import { Text } from 'react-native';
import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import { useAuthStore } from '../store/authStore';

// Import screens
import LoginScreen from '../screens/auth/LoginScreen';
import RegisterScreen from '../screens/auth/RegisterScreen';
import AppointmentsScreen from '../screens/appointments/AppointmentsScreen';
import AppointmentDetailScreen from '../screens/appointments/AppointmentDetailScreen';
import BookAppointmentScreen from '../screens/appointments/BookAppointmentScreen';
import DocumentsScreen from '../screens/documents/DocumentsScreen';
import DocumentDetailScreen from '../screens/documents/DocumentDetailScreen';
import ProfileScreen from '../screens/profile/ProfileScreen';
import EditProfileScreen from '../screens/profile/EditProfileScreen';
import ChangePasswordScreen from '../screens/profile/ChangePasswordScreen';
import NotificationSettingsScreen from '../screens/settings/NotificationSettingsScreen';
import BiometricSettingsScreen from '../screens/settings/BiometricSettingsScreen';
import LanguageSettingsScreen from '../screens/settings/LanguageSettingsScreen';
import ThemeSettingsScreen from '../screens/settings/ThemeSettingsScreen';

// Navigation types
export type RootStackParamList = {
  // Auth Stack
  Login: undefined;
  Register: undefined;

  // App Stack (Tab Navigator)
  MainTabs: undefined;

  // Nested screens
  AppointmentDetail: { appointmentId: number };
  BookAppointment: undefined;
  DocumentDetail: { documentId: number };
  EditProfile: undefined;
  ChangePassword: undefined;
  NotificationSettings: undefined;
  BiometricSettings: undefined;
  LanguageSettings: undefined;
  ThemeSettings: undefined;
};

export type MainTabsParamList = {
  Appointments: undefined;
  Documents: undefined;
  Profile: undefined;
};

const Stack = createNativeStackNavigator<RootStackParamList>();
const Tab = createBottomTabNavigator<MainTabsParamList>();

/**
 * Bottom Tab Navigator for main app screens
 */
function MainTabsNavigator() {
  return (
    <Tab.Navigator
      screenOptions={{
        headerStyle: {
          backgroundColor: '#3b82f6',
        },
        headerTintColor: '#fff',
        headerTitleStyle: {
          fontWeight: 'bold',
        },
        tabBarActiveTintColor: '#3b82f6',
        tabBarInactiveTintColor: '#6b7280',
        tabBarStyle: {
          backgroundColor: '#fff',
          borderTopColor: '#e5e7eb',
          borderTopWidth: 1,
          paddingBottom: 5,
          paddingTop: 5,
          height: 60,
        },
        tabBarLabelStyle: {
          fontSize: 12,
          fontWeight: '600',
        },
      }}
    >
      <Tab.Screen
        name="Appointments"
        component={AppointmentsScreen}
        options={{
          title: 'Rendez-vous',
          tabBarLabel: 'RDV',
          tabBarIcon: ({ color }) => <TabIcon icon="📅" color={color} />,
        }}
      />
      <Tab.Screen
        name="Documents"
        component={DocumentsScreen}
        options={{
          title: 'Mes Documents',
          tabBarLabel: 'Documents',
          tabBarIcon: ({ color }) => <TabIcon icon="📄" color={color} />,
        }}
      />
      <Tab.Screen
        name="Profile"
        component={ProfileScreen}
        options={{
          title: 'Mon Profil',
          tabBarLabel: 'Profil',
          tabBarIcon: ({ color }) => <TabIcon icon="👤" color={color} />,
        }}
      />
    </Tab.Navigator>
  );
}

/**
 * Simple tab icon component (using emoji)
 */
function TabIcon({ icon, color }: { icon: string; color: string }) {
  return (
    <Text style={{ fontSize: 24, opacity: color === '#6b7280' ? 0.5 : 1 }}>
      {icon}
    </Text>
  );
}

/**
 * Main App Navigator
 * Switches between Auth stack and App stack based on authentication status
 */
export function AppNavigator() {
  const { isAuthenticated, isLoading } = useAuthStore();

  // Show loading screen while checking authentication
  if (isLoading) {
    return null; // TODO: Add a proper loading screen
  }

  return (
    <NavigationContainer>
      <Stack.Navigator
        screenOptions={{
          headerStyle: {
            backgroundColor: '#3b82f6',
          },
          headerTintColor: '#fff',
          headerTitleStyle: {
            fontWeight: 'bold',
          },
        }}
      >
        {!isAuthenticated ? (
          // Auth Stack
          <>
            <Stack.Screen
              name="Login"
              component={LoginScreen}
              options={{
                title: 'Connexion',
                headerShown: false,
              }}
            />
            <Stack.Screen
              name="Register"
              component={RegisterScreen}
              options={{
                title: 'Inscription',
                headerShown: false,
              }}
            />
          </>
        ) : (
          // App Stack
          <>
            <Stack.Screen
              name="MainTabs"
              component={MainTabsNavigator}
              options={{
                headerShown: false,
              }}
            />
            <Stack.Screen
              name="AppointmentDetail"
              component={AppointmentDetailScreen}
              options={{
                title: 'Détail du Rendez-vous',
              }}
            />
            <Stack.Screen
              name="BookAppointment"
              component={BookAppointmentScreen}
              options={{
                title: 'Nouveau Rendez-vous',
              }}
            />
            <Stack.Screen
              name="DocumentDetail"
              component={DocumentDetailScreen}
              options={{
                title: 'Détail du Document',
              }}
            />
            <Stack.Screen
              name="EditProfile"
              component={EditProfileScreen}
              options={{
                title: 'Modifier mon profil',
              }}
            />
            <Stack.Screen
              name="ChangePassword"
              component={ChangePasswordScreen}
              options={{
                title: 'Changer le mot de passe',
              }}
            />
            <Stack.Screen
              name="NotificationSettings"
              component={NotificationSettingsScreen}
              options={{
                title: 'Notifications',
              }}
            />
            <Stack.Screen
              name="BiometricSettings"
              component={BiometricSettingsScreen}
              options={{
                title: 'Authentification biométrique',
              }}
            />
            <Stack.Screen
              name="LanguageSettings"
              component={LanguageSettingsScreen}
              options={{
                title: 'Langue',
              }}
            />
            <Stack.Screen
              name="ThemeSettings"
              component={ThemeSettingsScreen}
              options={{
                title: 'Thème',
              }}
            />
          </>
        )}
      </Stack.Navigator>
    </NavigationContainer>
  );
}
