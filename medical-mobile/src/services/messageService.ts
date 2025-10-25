import { apiClient } from './apiClient';
import {
  ApiResponse,
  Conversation,
  Message,
  SendMessageData,
  Doctor,
} from '../types/api.types';

/**
 * Message Service
 * Handles messaging API calls between patients and doctors
 */
export const messageService = {
  /**
   * Get all conversations for the authenticated patient
   */
  async getConversations(): Promise<ApiResponse<Conversation[]>> {
    const { data } = await apiClient.get<ApiResponse<Conversation[]>>('/messages');
    return data;
  },

  /**
   * Get conversation with a specific user
   */
  async getConversation(
    userId: number
  ): Promise<
    ApiResponse<{
      other_user: { id: number; name: string; email: string };
      messages: { data: Message[] };
    }>
  > {
    const { data } = await apiClient.get(`/messages/conversation/${userId}`);
    return data;
  },

  /**
   * Send a new message
   */
  async sendMessage(messageData: SendMessageData): Promise<ApiResponse<Message>> {
    const { data } = await apiClient.post<ApiResponse<Message>>('/messages', messageData);
    return data;
  },

  /**
   * Get list of doctors available for messaging
   */
  async getDoctors(): Promise<
    ApiResponse<
      Array<{
        id: number;
        name: string;
        specialization?: string;
        email: string;
      }>
    >
  > {
    const { data } = await apiClient.get('/messages/doctors');
    return data;
  },

  /**
   * Mark a message as read
   */
  async markAsRead(messageId: number): Promise<ApiResponse> {
    const { data } = await apiClient.post(`/messages/${messageId}/read`);
    return data;
  },

  /**
   * Get count of unread messages
   */
  async getUnreadCount(): Promise<ApiResponse<{ count: number }>> {
    const { data } = await apiClient.get<ApiResponse<{ count: number }>>(
      '/messages/unread-count'
    );
    return data;
  },
};
