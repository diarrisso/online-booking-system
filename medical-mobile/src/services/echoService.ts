import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import { useAuthStore } from '../store/authStore';

// Make Pusher available globally for Laravel Echo
(window as any).Pusher = Pusher;

/**
 * Laravel Echo Service
 * Manages WebSocket connections using Laravel Reverb
 */
class EchoService {
  private echo: Echo | null = null;
  private isConnected: boolean = false;

  /**
   * Initialize Echo connection
   */
  initialize() {
    const token = useAuthStore.getState().token;

    if (!token) {
      console.warn('Cannot initialize Echo: No auth token available');
      return;
    }

    if (this.echo) {
      console.log('Echo already initialized');
      return;
    }

    try {
      // Get Reverb configuration from environment variables
      const reverbHost = process.env.EXPO_PUBLIC_REVERB_HOST || 'localhost';
      const reverbPort = parseInt(process.env.EXPO_PUBLIC_REVERB_PORT || '8080');
      const reverbScheme = process.env.EXPO_PUBLIC_REVERB_SCHEME || 'http';
      const reverbKey = process.env.EXPO_PUBLIC_REVERB_APP_KEY || 'local-app-key';

      // Get API base URL for auth endpoint (remove /api/mobile/v1 suffix)
      const apiBaseUrl = process.env.EXPO_PUBLIC_API_BASE_URL || 'http://localhost:8000';
      const authBaseUrl = apiBaseUrl.replace(/\/api\/mobile\/v1$/, '');

      console.log('Initializing Echo with:', {
        reverbHost,
        reverbPort,
        reverbScheme,
        authBaseUrl
      });

      this.echo = new Echo({
        broadcaster: 'reverb',
        key: reverbKey,
        wsHost: reverbHost,
        wsPort: reverbPort,
        wssPort: reverbPort,
        forceTLS: reverbScheme === 'https',
        enabledTransports: ['ws', 'wss'],
        authEndpoint: `${authBaseUrl}/broadcasting/auth`,
        auth: {
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: 'application/json',
          },
        },
      });

      this.isConnected = true;
      console.log('Echo initialized successfully');
    } catch (error) {
      console.error('Failed to initialize Echo:', error);
      this.isConnected = false;
    }
  }

  /**
   * Disconnect Echo
   */
  disconnect() {
    if (this.echo) {
      this.echo.disconnect();
      this.echo = null;
      this.isConnected = false;
      console.log('Echo disconnected');
    }
  }

  /**
   * Get Echo instance
   */
  getEcho(): Echo | null {
    return this.echo;
  }

  /**
   * Check if Echo is connected
   */
  connected(): boolean {
    return this.isConnected;
  }

  /**
   * Listen to a private channel
   */
  private(channelName: string) {
    if (!this.echo) {
      console.warn('Echo not initialized');
      return null;
    }
    return this.echo.private(channelName);
  }

  /**
   * Listen to a public channel
   */
  channel(channelName: string) {
    if (!this.echo) {
      console.warn('Echo not initialized');
      return null;
    }
    return this.echo.channel(channelName);
  }

  /**
   * Listen to a presence channel
   */
  join(channelName: string) {
    if (!this.echo) {
      console.warn('Echo not initialized');
      return null;
    }
    return this.echo.join(channelName);
  }

  /**
   * Leave a channel
   */
  leave(channelName: string) {
    if (!this.echo) {
      console.warn('Echo not initialized');
      return;
    }
    this.echo.leave(channelName);
    console.log(`Left channel: ${channelName}`);
  }

  /**
   * Leave all channels
   */
  leaveAllChannels() {
    if (!this.echo) {
      return;
    }
    // Leave all channels
    Object.keys((this.echo as any).connector.channels).forEach((channelName) => {
      this.leave(channelName);
    });
  }
}

// Export singleton instance
export const echoService = new EchoService();
