import React, { useState } from 'react';
import {
  View,
  Text,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  Alert,
  ScrollView,
  Platform,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RouteProp } from '@react-navigation/native';
import { useQuery } from '@tanstack/react-query';
import * as FileSystem from 'expo-file-system';
import * as Sharing from 'expo-sharing';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { documentService } from '../../services/documentService';
import { QUERY_KEYS, API_BASE_URL } from '../../constants/config';
import { useAuthStore } from '../../store/authStore';

type DocumentDetailScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'DocumentDetail'
>;

type DocumentDetailScreenRouteProp = RouteProp<RootStackParamList, 'DocumentDetail'>;

interface Props {
  navigation: DocumentDetailScreenNavigationProp;
  route: DocumentDetailScreenRouteProp;
}

const categoryLabels: Record<string, string> = {
  prescription: 'Ordonnance',
  medical_report: 'Rapport médical',
  lab_result: 'Résultat de laboratoire',
  invoice: 'Facture',
  other: 'Autre',
};

export default function DocumentDetailScreen({ navigation, route }: Props) {
  const { documentId } = route.params;
  const [isDownloading, setIsDownloading] = useState(false);
  const token = useAuthStore((state) => state.token);

  const { data, isLoading } = useQuery({
    queryKey: [QUERY_KEYS.DOCUMENTS, documentId],
    queryFn: () => documentService.getDocument(documentId),
  });

  const document = data?.data;

  const handleDownload = async () => {
    if (!document) return;

    setIsDownloading(true);

    try {
      // Create download URL with auth token
      const downloadUrl = `${API_BASE_URL}/v1/documents/${documentId}/download`;

      // Generate a unique filename
      const fileUri = `${FileSystem.documentDirectory}${document.file_name}`;

      // Download the file
      const downloadResult = await FileSystem.downloadAsync(
        downloadUrl,
        fileUri,
        {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        }
      );

      if (downloadResult.status === 200) {
        // Check if sharing is available
        const isAvailable = await Sharing.isAvailableAsync();

        if (isAvailable) {
          // Share the file (opens system share sheet)
          await Sharing.shareAsync(downloadResult.uri, {
            mimeType: document.mime_type,
            dialogTitle: document.title,
          });
        } else {
          Alert.alert(
            'Téléchargement réussi',
            `Le fichier a été téléchargé dans : ${downloadResult.uri}`
          );
        }
      }
    } catch (error) {
      console.error('Download error:', error);
      Alert.alert(
        'Erreur de téléchargement',
        'Impossible de télécharger le document'
      );
    } finally {
      setIsDownloading(false);
    }
  };

  if (isLoading) {
    return (
      <View style={styles.centerContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
      </View>
    );
  }

  if (!document) {
    return (
      <View style={styles.centerContainer}>
        <Text style={styles.errorText}>Document non trouvé</Text>
      </View>
    );
  }

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <View style={styles.card}>
        <Text style={styles.title}>{document.title}</Text>

        <View style={styles.infoRow}>
          <Text style={styles.label}>Catégorie</Text>
          <Text style={styles.value}>
            {categoryLabels[document.category] || document.category}
          </Text>
        </View>

        {document.description && (
          <View style={styles.infoRow}>
            <Text style={styles.label}>Description</Text>
            <Text style={styles.value}>{document.description}</Text>
          </View>
        )}

        <View style={styles.infoRow}>
          <Text style={styles.label}>Nom du fichier</Text>
          <Text style={styles.value}>{document.file_name}</Text>
        </View>

        <View style={styles.infoRow}>
          <Text style={styles.label}>Taille</Text>
          <Text style={styles.value}>
            {(document.file_size / 1024).toFixed(1)} KB
          </Text>
        </View>

        <View style={styles.infoRow}>
          <Text style={styles.label}>Type de fichier</Text>
          <Text style={styles.value}>{document.mime_type}</Text>
        </View>

        <View style={styles.infoRow}>
          <Text style={styles.label}>Date d'ajout</Text>
          <Text style={styles.value}>
            {new Date(document.created_at).toLocaleDateString('fr-FR', {
              day: 'numeric',
              month: 'long',
              year: 'numeric',
              hour: '2-digit',
              minute: '2-digit',
            })}
          </Text>
        </View>
      </View>

      <TouchableOpacity
        style={[styles.downloadButton, isDownloading && styles.downloadButtonDisabled]}
        onPress={handleDownload}
        disabled={isDownloading}
      >
        {isDownloading ? (
          <ActivityIndicator color="#fff" />
        ) : (
          <>
            <Text style={styles.downloadIcon}>📥</Text>
            <Text style={styles.downloadButtonText}>Télécharger le document</Text>
          </>
        )}
      </TouchableOpacity>

      <Text style={styles.infoText}>
        Le document sera téléchargé et vous pourrez le partager ou l'ouvrir avec
        une autre application.
      </Text>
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
  centerContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
  card: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 20,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 8,
    elevation: 4,
    marginBottom: 20,
  },
  title: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 20,
  },
  infoRow: {
    marginBottom: 16,
  },
  label: {
    fontSize: 13,
    fontWeight: '600',
    color: '#6b7280',
    marginBottom: 4,
  },
  value: {
    fontSize: 16,
    color: '#374151',
  },
  downloadButton: {
    backgroundColor: '#3b82f6',
    borderRadius: 12,
    padding: 16,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 2,
  },
  downloadButtonDisabled: {
    backgroundColor: '#9ca3af',
  },
  downloadIcon: {
    fontSize: 20,
  },
  downloadButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: 'bold',
  },
  infoText: {
    marginTop: 16,
    fontSize: 13,
    color: '#6b7280',
    textAlign: 'center',
    lineHeight: 18,
  },
  errorText: {
    fontSize: 16,
    color: '#6b7280',
  },
});
