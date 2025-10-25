import React, { useState } from 'react';
import {
  View,
  Text,
  FlatList,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  Alert,
  RefreshControl,
  Platform,
} from 'react-native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { RootStackParamList } from '../../navigation/AppNavigator';
import { familyService } from '../../services/familyService';
import { FamilyMember } from '../../types/api.types';
import { QUERY_KEYS } from '../../constants/config';
import { getErrorMessage } from '../../services/apiClient';

type FamilyMembersListScreenNavigationProp = NativeStackNavigationProp<
  RootStackParamList,
  'FamilyMembersList'
>;

interface Props {
  navigation: FamilyMembersListScreenNavigationProp;
}

export default function FamilyMembersListScreen({ navigation }: Props) {
  const queryClient = useQueryClient();

  const {
    data,
    isLoading,
    refetch,
    isRefreshing,
  } = useQuery({
    queryKey: [QUERY_KEYS.FAMILY],
    queryFn: familyService.getFamilyMembers,
  });

  const deleteMutation = useMutation({
    mutationFn: familyService.deleteFamilyMember,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: [QUERY_KEYS.FAMILY] });
      Alert.alert('Succès', 'Membre de la famille supprimé avec succès');
    },
    onError: (error) => {
      Alert.alert('Erreur', getErrorMessage(error));
    },
  });

  const members = data?.data || [];

  const calculateAge = (dateOfBirth: string): number => {
    const today = new Date();
    const birthDate = new Date(dateOfBirth);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    if (
      monthDiff < 0 ||
      (monthDiff === 0 && today.getDate() < birthDate.getDate())
    ) {
      age--;
    }
    return age;
  };

  const getGenderLabel = (gender?: string): string => {
    switch (gender) {
      case 'male':
        return 'Masculin';
      case 'female':
        return 'Féminin';
      case 'other':
        return 'Autre';
      default:
        return '';
    }
  };

  const handleDelete = (member: FamilyMember) => {
    if (Platform.OS === 'web') {
      if (
        window.confirm(
          `Êtes-vous sûr de vouloir supprimer ${member.full_name} ?`
        )
      ) {
        deleteMutation.mutate(member.id);
      }
    } else {
      Alert.alert(
        'Confirmer la suppression',
        `Êtes-vous sûr de vouloir supprimer ${member.full_name} ?`,
        [
          { text: 'Annuler', style: 'cancel' },
          {
            text: 'Supprimer',
            style: 'destructive',
            onPress: () => deleteMutation.mutate(member.id),
          },
        ]
      );
    }
  };

  const renderMember = ({ item }: { item: FamilyMember }) => {
    const age = calculateAge(item.date_of_birth);

    return (
      <View style={styles.memberCard}>
        <View style={styles.memberAvatar}>
          <Text style={styles.memberAvatarText}>
            {item.first_name[0]}
            {item.last_name[0]}
          </Text>
        </View>

        <View style={styles.memberInfo}>
          <Text style={styles.memberName}>{item.full_name}</Text>
          <View style={styles.memberDetails}>
            <Text style={styles.memberDetail}>{item.relationship}</Text>
            <Text style={styles.memberDetailSeparator}>•</Text>
            <Text style={styles.memberDetail}>{age} ans</Text>
            {item.gender && (
              <>
                <Text style={styles.memberDetailSeparator}>•</Text>
                <Text style={styles.memberDetail}>
                  {getGenderLabel(item.gender)}
                </Text>
              </>
            )}
          </View>
          {item.phone && (
            <Text style={styles.memberContact}>📞 {item.phone}</Text>
          )}
          {item.blood_type && (
            <Text style={styles.memberContact}>
              🩸 Groupe sanguin: {item.blood_type}
            </Text>
          )}
          {item.allergies && (
            <Text style={styles.allergyTag}>⚠️ Allergies</Text>
          )}
        </View>

        <View style={styles.memberActions}>
          <TouchableOpacity
            style={styles.actionButton}
            onPress={() =>
              navigation.navigate('EditFamilyMember', { memberId: item.id })
            }
          >
            <Text style={styles.actionButtonText}>✏️</Text>
          </TouchableOpacity>
          <TouchableOpacity
            style={[styles.actionButton, styles.deleteButton]}
            onPress={() => handleDelete(item)}
            disabled={deleteMutation.isPending}
          >
            {deleteMutation.isPending ? (
              <ActivityIndicator size="small" color="#ef4444" />
            ) : (
              <Text style={styles.deleteButtonText}>🗑️</Text>
            )}
          </TouchableOpacity>
        </View>
      </View>
    );
  };

  const renderEmptyState = () => (
    <View style={styles.emptyContainer}>
      <Text style={styles.emptyIcon}>👨‍👩‍👧‍👦</Text>
      <Text style={styles.emptyTitle}>Aucun membre de la famille</Text>
      <Text style={styles.emptyText}>
        Ajoutez les membres de votre famille pour gérer leurs rendez-vous
      </Text>
      <TouchableOpacity
        style={styles.addButton}
        onPress={() => navigation.navigate('AddFamilyMember')}
      >
        <Text style={styles.addButtonText}>Ajouter un membre</Text>
      </TouchableOpacity>
    </View>
  );

  if (isLoading) {
    return (
      <View style={styles.centerContainer}>
        <ActivityIndicator size="large" color="#3b82f6" />
      </View>
    );
  }

  return (
    <View style={styles.container}>
      <FlatList
        data={members}
        keyExtractor={(item) => item.id.toString()}
        renderItem={renderMember}
        ListEmptyComponent={renderEmptyState}
        refreshControl={
          <RefreshControl
            refreshing={isRefreshing}
            onRefresh={refetch}
            colors={['#3b82f6']}
            tintColor="#3b82f6"
          />
        }
        contentContainerStyle={
          members.length === 0 && styles.emptyListContainer
        }
      />

      {/* Floating Action Button */}
      {members.length > 0 && (
        <TouchableOpacity
          style={styles.fab}
          onPress={() => navigation.navigate('AddFamilyMember')}
        >
          <Text style={styles.fabText}>+</Text>
        </TouchableOpacity>
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  centerContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
  memberCard: {
    flexDirection: 'row',
    backgroundColor: '#fff',
    margin: 12,
    marginTop: 0,
    borderRadius: 12,
    padding: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  memberAvatar: {
    width: 56,
    height: 56,
    borderRadius: 28,
    backgroundColor: '#3b82f6',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
  },
  memberAvatarText: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#fff',
  },
  memberInfo: {
    flex: 1,
  },
  memberName: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 4,
  },
  memberDetails: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 4,
  },
  memberDetail: {
    fontSize: 14,
    color: '#6b7280',
  },
  memberDetailSeparator: {
    fontSize: 14,
    color: '#6b7280',
    marginHorizontal: 6,
  },
  memberContact: {
    fontSize: 13,
    color: '#374151',
    marginTop: 2,
  },
  allergyTag: {
    fontSize: 12,
    color: '#ef4444',
    backgroundColor: '#fee2e2',
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 4,
    marginTop: 4,
    alignSelf: 'flex-start',
  },
  memberActions: {
    justifyContent: 'center',
    alignItems: 'center',
    gap: 8,
  },
  actionButton: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: '#f3f4f6',
    justifyContent: 'center',
    alignItems: 'center',
  },
  actionButtonText: {
    fontSize: 18,
  },
  deleteButton: {
    backgroundColor: '#fee2e2',
  },
  deleteButtonText: {
    fontSize: 18,
  },
  emptyContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    padding: 32,
  },
  emptyListContainer: {
    flexGrow: 1,
  },
  emptyIcon: {
    fontSize: 64,
    marginBottom: 16,
  },
  emptyTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#111827',
    marginBottom: 8,
  },
  emptyText: {
    fontSize: 16,
    color: '#6b7280',
    textAlign: 'center',
    marginBottom: 24,
  },
  addButton: {
    backgroundColor: '#3b82f6',
    paddingHorizontal: 24,
    paddingVertical: 12,
    borderRadius: 8,
  },
  addButtonText: {
    color: '#fff',
    fontSize: 16,
    fontWeight: '600',
  },
  fab: {
    position: 'absolute',
    right: 20,
    bottom: 20,
    width: 56,
    height: 56,
    borderRadius: 28,
    backgroundColor: '#3b82f6',
    justifyContent: 'center',
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.3,
    shadowRadius: 8,
    elevation: 8,
  },
  fabText: {
    color: '#fff',
    fontSize: 32,
    fontWeight: 'bold',
  },
});
