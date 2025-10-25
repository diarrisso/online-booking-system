import { apiClient as api } from './apiClient';

export interface VideoConference {
  id: number;
  meeting_id: string;
  meeting_link: string;
  scheduled_at: string;
  started_at?: string;
  ended_at?: string;
  duration_minutes?: number;
  status: 'scheduled' | 'active' | 'completed' | 'cancelled';
  notes?: string;
  host: {
    id: number;
    name: string;
  };
  appointment?: {
    id: number;
    type: string;
    date?: string;
    time_slot?: string;
  };
}

export interface VideoConferenceJoinResponse {
  success: boolean;
  meeting_link: string;
  meeting_id: string;
  status: string;
  scheduled_at: string;
}

class VideoConferenceService {
  /**
   * Get all video conferences for authenticated patient
   */
  async getConferences(): Promise<VideoConference[]> {
    const response = await api.get<{ success: boolean; conferences: VideoConference[] }>(
      '/video-conferences'
    );
    return response.data.conferences;
  }

  /**
   * Get upcoming video conferences (next 5)
   */
  async getUpcoming(): Promise<VideoConference[]> {
    const response = await api.get<{ success: boolean; conferences: VideoConference[] }>(
      '/video-conferences/upcoming'
    );
    return response.data.conferences;
  }

  /**
   * Get a specific video conference by ID
   */
  async getConference(id: number): Promise<VideoConference> {
    const response = await api.get<{ success: boolean; conference: VideoConference }>(
      `/video-conferences/${id}`
    );
    return response.data.conference;
  }

  /**
   * Join a video conference (returns meeting link)
   */
  async join(id: number): Promise<VideoConferenceJoinResponse> {
    const response = await api.post<VideoConferenceJoinResponse>(
      `/video-conferences/${id}/join`
    );
    return response.data;
  }
}

export const videoConferenceService = new VideoConferenceService();
