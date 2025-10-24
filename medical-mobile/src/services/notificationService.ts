import * as Notifications from 'expo-notifications';
import * as Device from 'expo-device';
import { Platform } from 'react-native';
import Constants from 'expo-constants';

/**
 * Configure how notifications are handled when the app is in foreground
 */
Notifications.setNotificationHandler({
  handleNotification: async () => ({
    shouldShowAlert: true,
    shouldPlaySound: true,
    shouldSetBadge: true,
  }),
});

/**
 * Notification Service
 * Handles push notifications registration and management
 */
export const notificationService = {
  /**
   * Register for push notifications and get the Expo Push Token
   */
  async registerForPushNotifications(): Promise<string | null> {
    let token: string | null = null;

    // Check if it's a physical device
    if (!Device.isDevice) {
      console.log('Push notifications only work on physical devices');
      return null;
    }

    try {
      // Check existing permissions
      const { status: existingStatus } = await Notifications.getPermissionsAsync();
      let finalStatus = existingStatus;

      // Request permissions if not granted
      if (existingStatus !== 'granted') {
        const { status } = await Notifications.requestPermissionsAsync();
        finalStatus = status;
      }

      // If permission denied, return null
      if (finalStatus !== 'granted') {
        console.log('Permission for notifications was denied');
        return null;
      }

      // Get the Expo Push Token
      const projectId = Constants.expoConfig?.extra?.eas?.projectId;

      if (!projectId) {
        console.warn('No project ID found');
        // For development, we can still get a token
        token = (await Notifications.getExpoPushTokenAsync()).data;
      } else {
        token = (
          await Notifications.getExpoPushTokenAsync({
            projectId,
          })
        ).data;
      }

      console.log('Expo Push Token:', token);

      // Configure Android notification channel
      if (Platform.OS === 'android') {
        await Notifications.setNotificationChannelAsync('default', {
          name: 'default',
          importance: Notifications.AndroidImportance.MAX,
          vibrationPattern: [0, 250, 250, 250],
          lightColor: '#3b82f6',
        });
      }

      return token;
    } catch (error) {
      console.error('Error registering for push notifications:', error);
      return null;
    }
  },

  /**
   * Schedule a local notification
   */
  async scheduleNotification(
    title: string,
    body: string,
    trigger: {
      seconds?: number;
      date?: Date;
    }
  ): Promise<string> {
    const notificationId = await Notifications.scheduleNotificationAsync({
      content: {
        title,
        body,
        sound: true,
        priority: Notifications.AndroidNotificationPriority.HIGH,
        data: { type: 'appointment_reminder' },
      },
      trigger:
        trigger.date
          ? trigger.date
          : trigger.seconds
          ? { seconds: trigger.seconds }
          : null,
    });

    return notificationId;
  },

  /**
   * Cancel a scheduled notification
   */
  async cancelNotification(notificationId: string): Promise<void> {
    await Notifications.cancelScheduledNotificationAsync(notificationId);
  },

  /**
   * Cancel all scheduled notifications
   */
  async cancelAllNotifications(): Promise<void> {
    await Notifications.cancelAllScheduledNotificationsAsync();
  },

  /**
   * Get all scheduled notifications
   */
  async getAllScheduledNotifications(): Promise<Notifications.NotificationRequest[]> {
    return await Notifications.getAllScheduledNotificationsAsync();
  },

  /**
   * Schedule appointment reminder (24h before)
   */
  async scheduleAppointmentReminder(
    appointmentDate: string,
    appointmentTime: string,
    doctorName: string
  ): Promise<string | null> {
    try {
      // Parse appointment date/time
      const appointmentDateTime = new Date(`${appointmentDate}T${appointmentTime}`);

      // Calculate reminder time (24 hours before)
      const reminderTime = new Date(appointmentDateTime);
      reminderTime.setHours(reminderTime.getHours() - 24);

      // Only schedule if reminder time is in the future
      if (reminderTime.getTime() > Date.now()) {
        const notificationId = await this.scheduleNotification(
          'Rappel de rendez-vous',
          `Votre rendez-vous avec ${doctorName} est demain à ${appointmentTime}`,
          { date: reminderTime }
        );

        console.log('Appointment reminder scheduled:', notificationId);
        return notificationId;
      } else {
        console.log('Appointment is too soon to schedule reminder');
        return null;
      }
    } catch (error) {
      console.error('Error scheduling appointment reminder:', error);
      return null;
    }
  },

  /**
   * Add notification received listener
   */
  addNotificationReceivedListener(
    callback: (notification: Notifications.Notification) => void
  ): Notifications.Subscription {
    return Notifications.addNotificationReceivedListener(callback);
  },

  /**
   * Add notification response listener (when user taps on notification)
   */
  addNotificationResponseReceivedListener(
    callback: (response: Notifications.NotificationResponse) => void
  ): Notifications.Subscription {
    return Notifications.addNotificationResponseReceivedListener(callback);
  },

  /**
   * Get badge count
   */
  async getBadgeCount(): Promise<number> {
    return await Notifications.getBadgeCountAsync();
  },

  /**
   * Set badge count
   */
  async setBadgeCount(count: number): Promise<void> {
    await Notifications.setBadgeCountAsync(count);
  },

  /**
   * Clear badge
   */
  async clearBadge(): Promise<void> {
    await Notifications.setBadgeCountAsync(0);
  },
};
