import React from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TouchableOpacity,
  ActivityIndicator,
  Alert,
} from 'react-native';
import { useQuery, useMutation } from '@tanstack/react-query';
import { useNavigation, useRoute, RouteProp } from '@react-navigation/native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { videoConferenceService } from '../../services/videoConferenceService';
import { QUERY_KEYS } from '../../constants/config';
import { format, parseISO, isPast, isFuture, isWithinInterval, subMinutes } from 'date-fns';
import { fr } from 'date-fns/locale';

type NavigationProp = NativeStackNavigationProp<RootStackParamList>;
type RouteParams = RouteProp<RootStackParamList, 'VideoConferenceDetail'>;

export default function VideoConferenceDetailScreen() {
  const navigation = useNavigation<NavigationProp>();
  const route = useRoute<RouteParams>();
  const { conferenceId } = route.params;

  const { data: conference, isLoading } = useQuery({
    queryKey: [QUERY_KEYS.VIDEO_CONFERENCE, conferenceId],
    queryFn: () => videoConferenceService.getConference(conferenceId),
  });

  const joinMutation = useMutation({
    mutationFn: () => videoConferenceService.join(conferenceId),
    onSuccess: (data) => {
      navigation.navigate('VideoConferenceRoom', {
        meetingLink: data.meeting_link,
        meetingId: data.meeting_id,
        conferenceId,
      });
    },
    onError: (error: any) => {
      Alert.alert(
        'Erreur',
        error.response?.data?.message || 'Impossible de rejoindre la vidéoconférence'
      );
    },
  });

  const handleJoin = () => {
    if (!conference) return;

    const scheduledDate = parseISO(conference.scheduled_at);
    const now = new Date();

    // Allow joining 10 minutes before scheduled time
    const canJoinFrom = subMinutes(scheduledDate, 10);

    if (isFuture(canJoinFrom)) {
      const timeUntil = format(canJoinFrom, "HH'h'mm", { locale: fr });
      Alert.alert(
        'Trop tôt',
        `Vous pourrez rejoindre la vidéoconférence à partir de ${timeUntil} (10 min avant l'heure prévue)`
      );
      return;
    }

    if (conference.status === 'cancelled') {
      Alert.alert('Annulée', 'Cette vidéoconférence a été annulée');
      return;
    }

    if (conference.status === 'completed') {
      Alert.alert('Terminée', 'Cette vidéoconférence est terminée');
      return;
    }

    joinMutation.mutate();
  };

  if (isLoading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
        <Text style={styles.loadingText}>Chargement...</Text>
      </View>
    );
  }

  if (!conference) {
    return (
      <View style={styles.errorContainer}>
        <Text style={styles.errorText}>Vidéoconférence introuvable</Text>
      </View>
    );
  }

  const scheduledDate = parseISO(conference.scheduled_at);
  const canJoin = conference.status === 'scheduled' || conference.status === 'active';

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Status Card */}
      <View style={styles.statusCard}>
        <Text style={styles.statusEmoji}>
          {conference.status === 'scheduled' ? '📅' :
           conference.status === 'active' ? '🔴' :
           conference.status === 'completed' ? '✅' : '❌'}
        </Text>
        <Text style={styles.statusTitle}>
          {conference.status === 'scheduled' ? 'Vidéoconférence planifiée' :
           conference.status === 'active' ? 'En cours' :
           conference.status === 'completed' ? 'Terminée' : 'Annulée'}
        </Text>
      </View>

      {/* Doctor Card */}
      <View style={styles.card}>
        <Text style={styles.cardTitle}>Médecin</Text>
        <View style={styles.doctorInfo}>
          <Text style={styles.doctorIcon}>👨‍⚕️</Text>
          <Text style={styles.doctorName}>Dr. {conference.host.name}</Text>
        </View>
      </View>

      {/* Schedule Card */}
      <View style={styles.card}>
        <Text style={styles.cardTitle}>Date et heure</Text>
        <Text style={styles.dateText}>
          📅 {format(scheduledDate, "EEEE d MMMM yyyy", { locale: fr })}
        </Text>
        <Text style={styles.timeText}>
          🕐 {format(scheduledDate, "HH'h'mm", { locale: fr })}
        </Text>
      </View>

      {/* Appointment Info */}
      {conference.appointment && (
        <View style={styles.card}>
          <Text style={styles.cardTitle}>Rendez-vous associé</Text>
          <Text style={styles.appointmentType}>🩺 {conference.appointment.type}</Text>
        </View>
      )}

      {/* Notes */}
      {conference.notes && (
        <View style={styles.card}>
          <Text style={styles.cardTitle}>Notes</Text>
          <Text style={styles.notesText}>{conference.notes}</Text>
        </View>
      )}

      {/* Duration (if completed) */}
      {conference.duration_minutes && (
        <View style={styles.card}>
          <Text style={styles.cardTitle}>Durée</Text>
          <Text style={styles.durationText}>⏱️ {conference.duration_minutes} minutes</Text>
        </View>
      )}

      {/* Join Button */}
      {canJoin && (
        <TouchableOpacity
          style={[
            styles.joinButton,
            joinMutation.isPending && styles.joinButtonDisabled,
          ]}
          onPress={handleJoin}
          disabled={joinMutation.isPending}
        >
          {joinMutation.isPending ? (
            <ActivityIndicator color="#fff" />
          ) : (
            <>
              <Text style={styles.joinButtonText}>
                {conference.status === 'active' ? '🔴 Rejoindre maintenant' : '📹 Rejoindre'}
              </Text>
              <Text style={styles.joinButtonSubtext}>
                Ouverture dans le navigateur
              </Text>
            </>
          )}
        </TouchableOpacity>
      )}

      {/* Info Banner */}
      <View style={styles.infoBanner}>
        <Text style={styles.infoBannerIcon}>💡</Text>
        <Text style={styles.infoBannerText}>
          Vous pouvez rejoindre la vidéoconférence 10 minutes avant l'heure prévue
        </Text>
      </View>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  content: {
    padding: 16,
  },
  loadingContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#f5f5f5',
  },
  loadingText: {
    marginTop: 12,
    fontSize: 16,
    color: '#6b7280',
  },
  errorContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#f5f5f5',
  },
  errorText: {
    fontSize: 16,
    color: '#ef4444',
  },
  statusCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 24,
    marginBottom: 16,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  statusEmoji: {
    fontSize: 48,
    marginBottom: 12,
  },
  statusTitle: {
    fontSize: 20,
    fontWeight: '600',
    color: '#1f2937',
  },
  card: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    marginBottom: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  cardTitle: {
    fontSize: 14,
    fontWeight: '600',
    color: '#6b7280',
    marginBottom: 12,
    textTransform: 'uppercase',
  },
  doctorInfo: {
    flexDirection: 'row',
    alignItems: 'center',
  },
  doctorIcon: {
    fontSize: 32,
    marginRight: 12,
  },
  doctorName: {
    fontSize: 18,
    fontWeight: '600',
    color: '#1f2937',
  },
  dateText: {
    fontSize: 16,
    color: '#1f2937',
    marginBottom: 8,
    fontWeight: '500',
  },
  timeText: {
    fontSize: 16,
    color: '#1f2937',
    fontWeight: '500',
  },
  appointmentType: {
    fontSize: 16,
    color: '#1f2937',
    fontWeight: '500',
  },
  notesText: {
    fontSize: 14,
    color: '#4b5563',
    lineHeight: 20,
  },
  durationText: {
    fontSize: 16,
    color: '#1f2937',
    fontWeight: '500',
  },
  joinButton: {
    backgroundColor: '#3b82f6',
    borderRadius: 12,
    padding: 16,
    alignItems: 'center',
    marginBottom: 16,
    shadowColor: '#3b82f6',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.3,
    shadowRadius: 8,
    elevation: 5,
  },
  joinButtonDisabled: {
    opacity: 0.6,
  },
  joinButtonText: {
    fontSize: 18,
    fontWeight: '700',
    color: '#fff',
    marginBottom: 4,
  },
  joinButtonSubtext: {
    fontSize: 12,
    color: '#dbeafe',
  },
  infoBanner: {
    flexDirection: 'row',
    backgroundColor: '#eff6ff',
    borderRadius: 12,
    padding: 16,
    alignItems: 'center',
  },
  infoBannerIcon: {
    fontSize: 24,
    marginRight: 12,
  },
  infoBannerText: {
    flex: 1,
    fontSize: 14,
    color: '#1e40af',
    lineHeight: 20,
  },
});
