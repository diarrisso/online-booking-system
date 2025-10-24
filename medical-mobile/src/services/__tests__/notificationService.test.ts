import { notificationService } from '../notificationService';
import * as Notifications from 'expo-notifications';
import * as Device from 'expo-device';

jest.mock('expo-notifications');
jest.mock('expo-device');

describe('notificationService', () => {
  beforeEach(() => {
    jest.clearAllMocks();
    (Device.isDevice as unknown as boolean) = true;
  });

  describe('registerForPushNotifications', () => {
    it('should return token when permissions are granted', async () => {
      (Notifications.getPermissionsAsync as jest.Mock).mockResolvedValueOnce({
        status: 'granted',
      });

      (Notifications.getExpoPushTokenAsync as jest.Mock).mockResolvedValueOnce({
        data: 'ExponentPushToken[test-token-123]',
      });

      const token = await notificationService.registerForPushNotifications();

      expect(token).toBe('ExponentPushToken[test-token-123]');
      expect(Notifications.getPermissionsAsync).toHaveBeenCalled();
      expect(Notifications.getExpoPushTokenAsync).toHaveBeenCalled();
    });

    it('should request permissions if not granted', async () => {
      (Notifications.getPermissionsAsync as jest.Mock).mockResolvedValueOnce({
        status: 'undetermined',
      });

      (Notifications.requestPermissionsAsync as jest.Mock).mockResolvedValueOnce({
        status: 'granted',
      });

      (Notifications.getExpoPushTokenAsync as jest.Mock).mockResolvedValueOnce({
        data: 'ExponentPushToken[test-token-456]',
      });

      const token = await notificationService.registerForPushNotifications();

      expect(token).toBe('ExponentPushToken[test-token-456]');
      expect(Notifications.requestPermissionsAsync).toHaveBeenCalled();
    });

    it('should return null if permissions are denied', async () => {
      (Notifications.getPermissionsAsync as jest.Mock).mockResolvedValueOnce({
        status: 'denied',
      });

      (Notifications.requestPermissionsAsync as jest.Mock).mockResolvedValueOnce({
        status: 'denied',
      });

      const token = await notificationService.registerForPushNotifications();

      expect(token).toBeNull();
    });

    it('should return null on simulator', async () => {
      (Device.isDevice as unknown as boolean) = false;

      const token = await notificationService.registerForPushNotifications();

      expect(token).toBeNull();
      expect(Notifications.getPermissionsAsync).not.toHaveBeenCalled();
    });
  });

  describe('scheduleNotification', () => {
    it('should schedule notification with seconds trigger', async () => {
      (
        Notifications.scheduleNotificationAsync as jest.Mock
      ).mockResolvedValueOnce('notification-id-123');

      const id = await notificationService.scheduleNotification(
        'Test Title',
        'Test Body',
        { seconds: 10 }
      );

      expect(id).toBe('notification-id-123');
      expect(Notifications.scheduleNotificationAsync).toHaveBeenCalledWith({
        content: {
          title: 'Test Title',
          body: 'Test Body',
        },
        trigger: { seconds: 10 },
      });
    });

    it('should schedule notification with date trigger', async () => {
      const triggerDate = new Date('2025-10-23T14:00:00');

      (
        Notifications.scheduleNotificationAsync as jest.Mock
      ).mockResolvedValueOnce('notification-id-456');

      const id = await notificationService.scheduleNotification(
        'Date Title',
        'Date Body',
        { date: triggerDate }
      );

      expect(id).toBe('notification-id-456');
      expect(Notifications.scheduleNotificationAsync).toHaveBeenCalledWith({
        content: {
          title: 'Date Title',
          body: 'Date Body',
        },
        trigger: triggerDate,
      });
    });
  });

  describe('scheduleAppointmentReminder', () => {
    it('should schedule reminder 24h before appointment', async () => {
      const futureDate = new Date();
      futureDate.setHours(futureDate.getHours() + 48); // 2 days in future
      const appointmentDate = futureDate.toISOString().split('T')[0];
      const appointmentTime = '14:00';

      (
        Notifications.scheduleNotificationAsync as jest.Mock
      ).mockResolvedValueOnce('reminder-id-789');

      const id = await notificationService.scheduleAppointmentReminder(
        appointmentDate,
        appointmentTime,
        'Dr. Smith'
      );

      expect(id).toBe('reminder-id-789');
      expect(Notifications.scheduleNotificationAsync).toHaveBeenCalled();
    });

    it('should return null if appointment is in the past', async () => {
      const pastDate = new Date();
      pastDate.setHours(pastDate.getHours() - 48);
      const appointmentDate = pastDate.toISOString().split('T')[0];
      const appointmentTime = '14:00';

      const id = await notificationService.scheduleAppointmentReminder(
        appointmentDate,
        appointmentTime,
        'Dr. Smith'
      );

      expect(id).toBeNull();
      expect(Notifications.scheduleNotificationAsync).not.toHaveBeenCalled();
    });
  });

  describe('cancelNotification', () => {
    it('should cancel notification by id', async () => {
      await notificationService.cancelNotification('notification-id-123');

      expect(
        Notifications.cancelScheduledNotificationAsync
      ).toHaveBeenCalledWith('notification-id-123');
    });
  });

  describe('cancelAllNotifications', () => {
    it('should cancel all scheduled notifications', async () => {
      await notificationService.cancelAllNotifications();

      expect(
        Notifications.cancelAllScheduledNotificationsAsync
      ).toHaveBeenCalled();
    });
  });

  describe('setBadgeCount', () => {
    it('should set badge count', async () => {
      await notificationService.setBadgeCount(5);

      expect(Notifications.setBadgeCountAsync).toHaveBeenCalledWith(5);
    });

    it('should set badge count to 0', async () => {
      await notificationService.setBadgeCount(0);

      expect(Notifications.setBadgeCountAsync).toHaveBeenCalledWith(0);
    });
  });
});
