import { authService } from '../authService';
import apiClient from '../apiClient';

// Mock the apiClient
jest.mock('../apiClient');
const mockedApiClient = apiClient as jest.Mocked<typeof apiClient>;

describe('authService', () => {
  beforeEach(() => {
    jest.clearAllMocks();
  });

  describe('login', () => {
    it('should login successfully with valid credentials', async () => {
      const mockResponse = {
        data: {
          success: true,
          message: 'Login successful',
          data: {
            token: 'test-token-123',
            user: {
              id: 1,
              name: 'Test User',
              email: 'test@example.com',
            },
            patient: {
              id: 1,
              first_name: 'Test',
              last_name: 'User',
              phone: '+33612345678',
            },
          },
        },
      };

      mockedApiClient.post.mockResolvedValueOnce(mockResponse);

      const result = await authService.login({
        email: 'test@example.com',
        password: 'password123',
        device_name: 'Test Device',
      });

      expect(mockedApiClient.post).toHaveBeenCalledWith('/v1/auth/login', {
        email: 'test@example.com',
        password: 'password123',
        device_name: 'Test Device',
      });

      expect(result.success).toBe(true);
      expect(result.data?.token).toBe('test-token-123');
      expect(result.data?.user.email).toBe('test@example.com');
    });

    it('should handle login error with invalid credentials', async () => {
      mockedApiClient.post.mockRejectedValueOnce({
        response: {
          status: 401,
          data: {
            message: 'Invalid credentials',
          },
        },
      });

      await expect(
        authService.login({
          email: 'test@example.com',
          password: 'wrong-password',
          device_name: 'Test Device',
        })
      ).rejects.toThrow();

      expect(mockedApiClient.post).toHaveBeenCalledTimes(1);
    });
  });

  describe('register', () => {
    it('should register a new user successfully', async () => {
      const mockResponse = {
        data: {
          success: true,
          message: 'Registration successful',
          data: {
            token: 'new-token-456',
            user: {
              id: 2,
              name: 'New User',
              email: 'new@example.com',
            },
            patient: null,
          },
        },
      };

      mockedApiClient.post.mockResolvedValueOnce(mockResponse);

      const result = await authService.register({
        name: 'New User',
        email: 'new@example.com',
        password: 'password123',
        password_confirmation: 'password123',
        phone: '+33612345678',
        device_name: 'Test Device',
      });

      expect(result.success).toBe(true);
      expect(result.data?.user.name).toBe('New User');
    });

    it('should handle registration error with existing email', async () => {
      mockedApiClient.post.mockRejectedValueOnce({
        response: {
          status: 422,
          data: {
            message: 'Email already exists',
          },
        },
      });

      await expect(
        authService.register({
          name: 'Test User',
          email: 'existing@example.com',
          password: 'password123',
          password_confirmation: 'password123',
          phone: '+33612345678',
          device_name: 'Test Device',
        })
      ).rejects.toThrow();
    });
  });

  describe('logout', () => {
    it('should logout successfully', async () => {
      const mockResponse = {
        data: {
          success: true,
          message: 'Logged out successfully',
        },
      };

      mockedApiClient.post.mockResolvedValueOnce(mockResponse);

      const result = await authService.logout();

      expect(mockedApiClient.post).toHaveBeenCalledWith('/v1/auth/logout');
      expect(result.success).toBe(true);
    });
  });

  describe('changePassword', () => {
    it('should change password successfully', async () => {
      const mockResponse = {
        data: {
          success: true,
          message: 'Password changed successfully',
        },
      };

      mockedApiClient.post.mockResolvedValueOnce(mockResponse);

      const result = await authService.changePassword({
        current_password: 'old-password',
        password: 'new-password',
        password_confirmation: 'new-password',
      });

      expect(mockedApiClient.post).toHaveBeenCalledWith(
        '/v1/profile/password',
        {
          current_password: 'old-password',
          password: 'new-password',
          password_confirmation: 'new-password',
        }
      );

      expect(result.success).toBe(true);
    });

    it('should handle incorrect current password', async () => {
      mockedApiClient.post.mockRejectedValueOnce({
        response: {
          status: 422,
          data: {
            message: 'Current password is incorrect',
          },
        },
      });

      await expect(
        authService.changePassword({
          current_password: 'wrong-password',
          password: 'new-password',
          password_confirmation: 'new-password',
        })
      ).rejects.toThrow();
    });
  });
});
