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
      '/documents',
      { params }
    );
    return data;
  },

  /**
   * Get single document details
   */
  async getDocument(id: number): Promise<ApiResponse<PatientDocument>> {
    const { data } = await apiClient.get<ApiResponse<PatientDocument>>(
      `/documents/${id}`
    );
    return data;
  },

  /**
   * Download document file
   * Returns the file blob
   */
  async downloadDocument(id: number): Promise<Blob> {
    const { data } = await apiClient.get(`/documents/${id}/download`, {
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
    const { data } = await apiClient.get('/documents/statistics');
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
      '/prescriptions',
      { params }
    );
    return data;
  },

  /**
   * Download prescription PDF
   */
  async downloadPrescription(id: number): Promise<Blob> {
    const { data } = await apiClient.get(`/prescriptions/${id}/download`, {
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
      '/certificates',
      { params }
    );
    return data;
  },

  /**
   * Download certificate PDF
   */
  async downloadCertificate(id: number): Promise<Blob> {
    const { data } = await apiClient.get(`/certificates/${id}/download`, {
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
    const { data } = await apiClient.get<PaginatedResponse<Invoice>>('/invoices', {
      params,
    });
    return data;
  },

  /**
   * Download invoice PDF
   */
  async downloadInvoice(id: number): Promise<Blob> {
    const { data } = await apiClient.get(`/invoices/${id}/download`, {
      responseType: 'blob',
    });
    return data;
  },
};
