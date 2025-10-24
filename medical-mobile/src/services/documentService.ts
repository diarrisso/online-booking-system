import { apiClient } from './apiClient';
import {
  PaginatedResponse,
  PatientDocument,
  Prescription,
  MedicalCertificate,
  Invoice,
  ApiResponse,
} from '../types/api.types';

interface GetDocumentsParams {
  page?: number;
  per_page?: number;
  category?: string;
}

/**
 * Document Service
 * Handles all document-related API calls (patient documents, prescriptions, certificates, invoices)
 */
export const documentService = {
  /**
   * Get patient documents list
   */
  async getDocuments(
    params?: GetDocumentsParams
  ): Promise<PaginatedResponse<PatientDocument>> {
    const { data } = await apiClient.get<PaginatedResponse<PatientDocument>>(
      '/v1/documents',
      { params }
    );
    return data;
  },

  /**
   * Get single document details
   */
  async getDocument(id: number): Promise<ApiResponse<PatientDocument>> {
    const { data } = await apiClient.get<ApiResponse<PatientDocument>>(
      `/v1/documents/${id}`
    );
    return data;
  },

  /**
   * Download document file
   * Returns the file blob
   */
  async downloadDocument(id: number): Promise<Blob> {
    const { data } = await apiClient.get(`/v1/documents/${id}/download`, {
      responseType: 'blob',
    });
    return data;
  },

  /**
   * Get document statistics
   */
  async getDocumentStatistics(): Promise<
    ApiResponse<{
      total: number;
      by_category: Record<string, number>;
      recent_count: number;
    }>
  > {
    const { data } = await apiClient.get('/v1/documents/statistics');
    return data;
  },

  /**
   * Get prescriptions list
   */
  async getPrescriptions(params?: {
    page?: number;
    per_page?: number;
  }): Promise<PaginatedResponse<Prescription>> {
    const { data } = await apiClient.get<PaginatedResponse<Prescription>>(
      '/v1/prescriptions',
      { params }
    );
    return data;
  },

  /**
   * Download prescription PDF
   */
  async downloadPrescription(id: number): Promise<Blob> {
    const { data } = await apiClient.get(`/v1/prescriptions/${id}/download`, {
      responseType: 'blob',
    });
    return data;
  },

  /**
   * Get medical certificates list
   */
  async getCertificates(params?: {
    page?: number;
    per_page?: number;
  }): Promise<PaginatedResponse<MedicalCertificate>> {
    const { data } = await apiClient.get<PaginatedResponse<MedicalCertificate>>(
      '/v1/certificates',
      { params }
    );
    return data;
  },

  /**
   * Download certificate PDF
   */
  async downloadCertificate(id: number): Promise<Blob> {
    const { data } = await apiClient.get(`/v1/certificates/${id}/download`, {
      responseType: 'blob',
    });
    return data;
  },

  /**
   * Get invoices list
   */
  async getInvoices(params?: {
    page?: number;
    per_page?: number;
  }): Promise<PaginatedResponse<Invoice>> {
    const { data } = await apiClient.get<PaginatedResponse<Invoice>>('/v1/invoices', {
      params,
    });
    return data;
  },

  /**
   * Download invoice PDF
   */
  async downloadInvoice(id: number): Promise<Blob> {
    const { data } = await apiClient.get(`/v1/invoices/${id}/download`, {
      responseType: 'blob',
    });
    return data;
  },
};
