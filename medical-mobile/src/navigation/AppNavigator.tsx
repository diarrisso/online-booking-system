import React from 'react';
import { Text } from 'react-native';
import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { createMaterialTopTabNavigator } from '@react-navigation/material-top-tabs';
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
import PrivacySettingsScreen from '../screens/settings/PrivacySettingsScreen';
import MessagesListScreen from '../screens/messages/MessagesListScreen';
import ConversationScreen from '../screens/messages/ConversationScreen';
import NewMessageScreen from '../screens/messages/NewMessageScreen';
import FamilyMembersListScreen from '../screens/family/FamilyMembersListScreen';
import AddFamilyMemberScreen from '../screens/family/AddFamilyMemberScreen';
import EditFamilyMemberScreen from '../screens/family/EditFamilyMemberScreen';
import VideoConferencesListScreen from '../screens/video/VideoConferencesListScreen';
import VideoConferenceDetailScreen from '../screens/video/VideoConferenceDetailScreen';
import VideoConferenceRoomScreen from '../screens/video/VideoConferenceRoomScreen';
import DoctorAgendaScreen from '../screens/doctor/DoctorAgendaScreen';
import DoctorWaitingRoomScreen from '../screens/doctor/DoctorWaitingRoomScreen';
import PatientMedicalRecordScreen from '../screens/doctor/PatientMedicalRecordScreen';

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
  PrivacySettings: undefined;

  // Messages screens
  MessagesList: undefined;
  Conversation: { userId: number; userName: string };
  NewMessage: undefined;

  // Family screens
  FamilyMembersList: undefined;
  AddFamilyMember: undefined;
  EditFamilyMember: { memberId: number };

  // Video Conference screens
  VideoConferencesList: undefined;
  VideoConferenceDetail: { conferenceId: number };
  VideoConferenceRoom: { meetingLink: string; meetingId: string; conferenceId: number };

  // Doctor screens
  DoctorAgenda: undefined;
  DoctorWaitingRoom: undefined;
  PatientMedicalRecord: { patientId: number };
};

export type MainTabsParamList = {
  Appointments: undefined;
  Messages: undefined;
  VideoConferences: undefined;
  Family: undefined;
  Documents: undefined;
  Profile: undefined;
};

const Stack = createNativeStackNavigator<RootStackParamList>();
const Tab = createMaterialTopTabNavigator<MainTabsParamList>();

/**
 * Bottom Tab Navigator for main app screens
 */
function MainTabsNavigator() {
  return (
    <Tab.Navigator
      screenOptions={{
        tabBarActiveTintColor: '#fff',
        tabBarInactiveTintColor: '#cbd5e1',
        tabBarStyle: {
          backgroundColor: '#3b82f6',
          paddingTop: 40, // Space for status bar
        },
        tabBarLabelStyle: {
          fontSize: 11,
          fontWeight: '600',
          textTransform: 'none',
        },
        tabBarIndicatorStyle: {
          backgroundColor: '#fff',
          height: 3,
        },
        tabBarScrollEnabled: true,
        tabBarPressColor: 'rgba(255, 255, 255, 0.1)',
      }}
    >
      <Tab.Screen
        name="Appointments"
        component={AppointmentsScreen}
        options={{
          title: 'Rendez-vous',
          tabBarLabel: '📅 RDV',
        }}
      />
      <Tab.Screen
        name="Messages"
        component={MessagesListScreen}
        options={{
          title: 'Messages',
          tabBarLabel: '💬 Messages',
        }}
      />
      <Tab.Screen
        name="VideoConferences"
        component={VideoConferencesListScreen}
        options={{
          title: 'Vidéoconférences',
          tabBarLabel: '📹 Vidéos',
        }}
      />
      <Tab.Screen
        name="Family"
        component={FamilyMembersListScreen}
        options={{
          title: 'Ma Famille',
          tabBarLabel: '👨‍👩‍👧‍👦 Famille',
        }}
      />
      <Tab.Screen
        name="Documents"
        component={DocumentsScreen}
        options={{
          title: 'Mes Documents',
          tabBarLabel: '📄 Docs',
        }}
      />
      <Tab.Screen
        name="Profile"
        component={ProfileScreen}
        options={{
          title: 'Mon Profil',
          tabBarLabel: '👤 Profil',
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
            <Stack.Screen
              name="PrivacySettings"
              component={PrivacySettingsScreen}
              options={{
                title: 'Confidentialité & RGPD',
              }}
            />
            <Stack.Screen
              name="Conversation"
              component={ConversationScreen}
              options={{
                title: 'Conversation',
              }}
            />
            <Stack.Screen
              name="NewMessage"
              component={NewMessageScreen}
              options={{
                title: 'Nouveau message',
              }}
            />
            <Stack.Screen
              name="AddFamilyMember"
              component={AddFamilyMemberScreen}
              options={{
                title: 'Ajouter un membre',
              }}
            />
            <Stack.Screen
              name="EditFamilyMember"
              component={EditFamilyMemberScreen}
              options={{
                title: 'Modifier le membre',
              }}
            />
            <Stack.Screen
              name="VideoConferenceDetail"
              component={VideoConferenceDetailScreen}
              options={{
                title: 'Détails vidéoconférence',
              }}
            />
            <Stack.Screen
              name="VideoConferenceRoom"
              component={VideoConferenceRoomScreen}
              options={{
                title: 'Vidéoconférence',
                headerShown: false,
              }}
            />
            <Stack.Screen
              name="DoctorAgenda"
              component={DoctorAgendaScreen}
              options={{
                title: 'Mon Agenda',
              }}
            />
            <Stack.Screen
              name="DoctorWaitingRoom"
              component={DoctorWaitingRoomScreen}
              options={{
                title: 'Salle d\'Attente',
              }}
            />
            <Stack.Screen
              name="PatientMedicalRecord"
              component={PatientMedicalRecordScreen}
              options={{
                title: 'Dossier Médical',
              }}
            />
          </>
        )}
      </Stack.Navigator>
    </NavigationContainer>
  );
}
