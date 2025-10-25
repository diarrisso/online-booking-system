import React from 'react';
import {
  View,
  Text,
  StyleSheet,
  FlatList,
  TouchableOpacity,
  RefreshControl,
  ActivityIndicator,
} from 'react-native';
import { useQuery } from '@tanstack/react-query';
import { useNavigation } from '@react-navigation/native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { videoConferenceService, VideoConference } from '../../services/videoConferenceService';
import { QUERY_KEYS } from '../../constants/config';
import { format, parseISO } from 'date-fns';
import { fr } from 'date-fns/locale';

type NavigationProp = NativeStackNavigationProp<RootStackParamList>;

export default function VideoConferencesListScreen() {
  const navigation = useNavigation<NavigationProp>();

  const { data: conferences, isLoading, refetch, isRefetching } = useQuery({
    queryKey: [QUERY_KEYS.VIDEO_CONFERENCES],
    queryFn: videoConferenceService.getConferences,
  });

  const getStatusColor = (status: VideoConference['status']) => {
    switch (status) {
      case 'scheduled':
        return '#3b82f6'; // blue
      case 'active':
        return '#10b981'; // green
      case 'completed':
        return '#6b7280'; // gray
      case 'cancelled':
        return '#ef4444'; // red
      default:
        return '#6b7280';
    }
  };

  const getStatusText = (status: VideoConference['status']) => {
    switch (status) {
      case 'scheduled':
        return 'Planifiée';
      case 'active':
        return 'En cours';
      case 'completed':
        return 'Terminée';
      case 'cancelled':
        return 'Annulée';
      default:
        return status;
    }
  };

  const renderConferenceItem = ({ item }: { item: VideoConference }) => (
    <TouchableOpacity
      style={styles.conferenceCard}
      onPress={() => navigation.navigate('VideoConferenceDetail', { conferenceId: item.id })}
    >
      <View style={styles.cardHeader}>
        <Text style={styles.doctorName}>👨‍⚕️ Dr. {item.host.name}</Text>
        <View style={[styles.statusBadge, { backgroundColor: getStatusColor(item.status) }]}>
          <Text style={styles.statusText}>{getStatusText(item.status)}</Text>
        </View>
      </View>

      <View style={styles.cardBody}>
        <View style={styles.infoRow}>
          <Text style={styles.infoLabel}>📅 Date:</Text>
          <Text style={styles.infoValue}>
            {format(parseISO(item.scheduled_at), "d MMMM yyyy 'à' HH'h'mm", { locale: fr })}
          </Text>
        </View>

        {item.appointment && (
          <View style={styles.infoRow}>
            <Text style={styles.infoLabel}>🩺 Type:</Text>
            <Text style={styles.infoValue}>{item.appointment.type}</Text>
          </View>
        )}

        {item.notes && (
          <View style={styles.infoRow}>
            <Text style={styles.infoLabel}>📝 Notes:</Text>
            <Text style={styles.infoValue} numberOfLines={2}>
              {item.notes}
            </Text>
          </View>
        )}

        {item.duration_minutes && (
          <View style={styles.infoRow}>
            <Text style={styles.infoLabel}>⏱️ Durée:</Text>
            <Text style={styles.infoValue}>{item.duration_minutes} minutes</Text>
          </View>
        )}
      </View>

      {(item.status === 'scheduled' || item.status === 'active') && (
        <View style={styles.cardFooter}>
          <Text style={styles.joinHint}>Appuyez pour rejoindre →</Text>
        </View>
      )}
    </TouchableOpacity>
  );

  const renderEmptyState = () => (
    <View style={styles.emptyState}>
      <Text style={styles.emptyIcon}>📹</Text>
      <Text style={styles.emptyTitle}>Aucune vidéoconférence</Text>
      <Text style={styles.emptyText}>
        Les vidéoconférences planifiées avec votre médecin apparaîtront ici
      </Text>
    </View>
  );

  if (isLoading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
        <Text style={styles.loadingText}>Chargement...</Text>
      </View>
    );
  }

  return (
    <View style={styles.container}>
      <FlatList
        data={conferences}
        renderItem={renderConferenceItem}
        keyExtractor={(item) => item.id.toString()}
        contentContainerStyle={styles.listContent}
        ListEmptyComponent={renderEmptyState}
        refreshControl={
          <RefreshControl refreshing={isRefetching} onRefresh={refetch} colors={['#3b82f6']} />
        }
      />
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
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
  listContent: {
    padding: 16,
  },
  conferenceCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    marginBottom: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  cardHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    padding: 16,
    borderBottomWidth: 1,
    borderBottomColor: '#f0f0f0',
  },
  doctorName: {
    fontSize: 18,
    fontWeight: '600',
    color: '#1f2937',
    flex: 1,
  },
  statusBadge: {
    paddingHorizontal: 12,
    paddingVertical: 4,
    borderRadius: 12,
  },
  statusText: {
    color: '#fff',
    fontSize: 12,
    fontWeight: '600',
  },
  cardBody: {
    padding: 16,
  },
  infoRow: {
    flexDirection: 'row',
    marginBottom: 8,
  },
  infoLabel: {
    fontSize: 14,
    color: '#6b7280',
    width: 80,
  },
  infoValue: {
    fontSize: 14,
    color: '#1f2937',
    flex: 1,
    fontWeight: '500',
  },
  cardFooter: {
    padding: 12,
    backgroundColor: '#f9fafb',
    borderBottomLeftRadius: 12,
    borderBottomRightRadius: 12,
    alignItems: 'center',
  },
  joinHint: {
    fontSize: 14,
    color: '#3b82f6',
    fontWeight: '600',
  },
  emptyState: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 60,
  },
  emptyIcon: {
    fontSize: 64,
    marginBottom: 16,
  },
  emptyTitle: {
    fontSize: 20,
    fontWeight: '600',
    color: '#1f2937',
    marginBottom: 8,
  },
  emptyText: {
    fontSize: 14,
    color: '#6b7280',
    textAlign: 'center',
    paddingHorizontal: 32,
  },
});
