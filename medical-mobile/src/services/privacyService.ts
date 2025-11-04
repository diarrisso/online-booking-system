import apiClient from './apiClient';

export interface PrivacyConsent {
  id: number;
  type: string;
  description: string;
  granted: boolean;
  granted_at: string | null;
}

export interface ExportDataResponse {
  download_url: string;
  expires_at: string;
  format: 'json' | 'pdf' | 'zip';
}

class PrivacyService {
  /**
   * Get user's privacy consents
   */
  async getConsents(): Promise<PrivacyConsent[]> {
    const response = await apiClient.get('/privacy/consents');
    return response.data.data;
  }

  /**
   * Update a specific consent
   */
  async updateConsent(consentId: number, granted: boolean): Promise<void> {
    await apiClient.post(`/privacy/consents/${consentId}`, {
      granted,
    });
  }

  /**
   * Request data export (GDPR Article 15)
   */
  async requestDataExport(format: 'json' | 'pdf' | 'zip' = 'json'): Promise<ExportDataResponse> {
    const response = await apiClient.post('/privacy/export-data', {
      format,
    });
    return response.data;
  }

  /**
   * Request account deletion (GDPR Article 17 - Right to be forgotten)
   */
  async requestAccountDeletion(reason?: string): Promise<void> {
    await apiClient.post('/privacy/delete-account', {
      reason,
    });
  }

  /**
   * Get privacy policy
   */
  async getPrivacyPolicy(): Promise<{ content: string; updated_at: string }> {
    const response = await apiClient.get('/privacy/policy');
    return response.data;
  }

  /**
   * Get data retention policy
   */
  async getDataRetentionPolicy(): Promise<{ content: string }> {
    const response = await apiClient.get('/privacy/data-retention');
    return response.data;
  }
}

export const privacyService = new PrivacyService();
