import React, { useState } from 'react';
import {
  View,
  Text,
  FlatList,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  RefreshControl,
  Alert,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useQuery } from '@tanstack/react-query';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { documentService } from '../../services/documentService';
import { PatientDocument } from '../../types/api.types';
import { QUERY_KEYS } from '../../constants/config';

type DocumentsScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'Documents'
>;

interface Props {
  navigation: DocumentsScreenNavigationProp;
}

const categoryLabels: Record<string, string> = {
  prescription: 'Ordonnance',
  medical_report: 'Rapport médical',
  lab_result: 'Résultat de laboratoire',
  invoice: 'Facture',
  other: 'Autre',
};

const categoryIcons: Record<string, string> = {
  prescription: '💊',
  medical_report: '📋',
  lab_result: '🔬',
  invoice: '💰',
  other: '📄',
};

export default function DocumentsScreen({ navigation }: Props) {
  const [selectedCategory, setSelectedCategory] = useState<string | undefined>(undefined);

  const { data, isLoading, refetch, isRefetching } = useQuery({
    queryKey: [QUERY_KEYS.DOCUMENTS, selectedCategory],
    queryFn: () =>
      documentService.getDocuments({
        category: selectedCategory,
      }),
  });

  const documents = data?.data?.data || [];

  const renderDocument = ({ item }: { item: PatientDocument }) => {
    return (
      <TouchableOpacity
        style={styles.documentCard}
        onPress={() => navigation.navigate('DocumentDetail', { documentId: item.id })}
      >
        <View style={styles.documentHeader}>
          <Text style={styles.categoryIcon}>
            {categoryIcons[item.category] || '📄'}
          </Text>
          <View style={styles.documentInfo}>
            <Text style={styles.documentTitle}>{item.title}</Text>
            <Text style={styles.categoryLabel}>
              {categoryLabels[item.category] || item.category}
            </Text>
          </View>
        </View>

        {item.description && (
          <Text style={styles.description} numberOfLines={2}>
            {item.description}
          </Text>
        )}

        <View style={styles.documentFooter}>
          <Text style={styles.dateText}>
            {new Date(item.created_at).toLocaleDateString('fr-FR', {
              day: 'numeric',
              month: 'long',
              year: 'numeric',
            })}
          </Text>
          <Text style={styles.sizeText}>
            {(item.file_size / 1024).toFixed(1)} KB
          </Text>
        </View>
      </TouchableOpacity>
    );
  };

  const renderCategoryFilter = () => {
    const categories = [
      { key: undefined, label: 'Tous' },
      { key: 'prescription', label: 'Ordonnances' },
      { key: 'medical_report', label: 'Rapports' },
      { key: 'lab_result', label: 'Résultats' },
      { key: 'invoice', label: 'Factures' },
    ];

    return (
      <View style={styles.filterContainer}>
        <FlatList
          horizontal
          data={categories}
          keyExtractor={(item) => item.key || 'all'}
          renderItem={({ item }) => (
            <TouchableOpacity
              style={[
                styles.categoryChip,
                selectedCategory === item.key && styles.categoryChipActive,
              ]}
              onPress={() => setSelectedCategory(item.key)}
            >
              <Text
                style={[
                  styles.categoryChipText,
                  selectedCategory === item.key && styles.categoryChipTextActive,
                ]}
              >
                {item.label}
              </Text>
            </TouchableOpacity>
          )}
          showsHorizontalScrollIndicator={false}
          contentContainerStyle={styles.filterList}
        />
      </View>
    );
  };

  return (
    <View style={styles.container}>
      {renderCategoryFilter()}

      {isLoading ? (
        <View style={styles.centerContainer}>
          <ActivityIndicator size="large" color="#3b82f6" />
        </View>
      ) : documents.length === 0 ? (
        <View style={styles.centerContainer}>
          <Text style={styles.emptyIcon}>📭</Text>
          <Text style={styles.emptyText}>Aucun document disponible</Text>
          <Text style={styles.emptySubtext}>
            Vos documents médicaux apparaîtront ici
          </Text>
        </View>
      ) : (
        <FlatList
          data={documents}
          renderItem={renderDocument}
          keyExtractor={(item) => item.id.toString()}
          contentContainerStyle={styles.listContent}
          refreshControl={
            <RefreshControl refreshing={isRefetching} onRefresh={refetch} />
          }
        />
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  filterContainer: {
    backgroundColor: '#fff',
    borderBottomWidth: 1,
    borderBottomColor: '#e5e7eb',
  },
  filterList: {
    paddingHorizontal: 16,
    paddingVertical: 12,
    gap: 8,
  },
  categoryChip: {
    paddingHorizontal: 16,
    paddingVertical: 8,
    borderRadius: 20,
    backgroundColor: '#f3f4f6',
    marginRight: 8,
  },
  categoryChipActive: {
    backgroundColor: '#3b82f6',
  },
  categoryChipText: {
    fontSize: 14,
    fontWeight: '600',
    color: '#6b7280',
  },
  categoryChipTextActive: {
    color: '#fff',
  },
  centerContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    padding: 20,
  },
  emptyIcon: {
    fontSize: 64,
    marginBottom: 16,
  },
  emptyText: {
    fontSize: 18,
    fontWeight: '600',
    color: '#374151',
    marginBottom: 8,
  },
  emptySubtext: {
    fontSize: 14,
    color: '#6b7280',
    textAlign: 'center',
  },
  listContent: {
    padding: 16,
    gap: 12,
  },
  documentCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 2,
  },
  documentHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 12,
  },
  categoryIcon: {
    fontSize: 32,
    marginRight: 12,
  },
  documentInfo: {
    flex: 1,
  },
  documentTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#111827',
    marginBottom: 4,
  },
  categoryLabel: {
    fontSize: 13,
    color: '#6b7280',
  },
  description: {
    fontSize: 14,
    color: '#4b5563',
    marginBottom: 12,
    lineHeight: 20,
  },
  documentFooter: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingTop: 12,
    borderTopWidth: 1,
    borderTopColor: '#e5e7eb',
  },
  dateText: {
    fontSize: 12,
    color: '#6b7280',
  },
  sizeText: {
    fontSize: 12,
    color: '#9ca3af',
  },
});
