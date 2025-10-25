import React, { useState, useRef } from 'react';
import {
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  Alert,
  ActivityIndicator,
} from 'react-native';
import { WebView } from 'react-native-webview';
import { useRoute, useNavigation, RouteProp } from '@react-navigation/native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';
import { RootStackParamList } from '../../navigation/AppNavigator';

type RouteParams = RouteProp<RootStackParamList, 'VideoConferenceRoom'>;
type NavigationProp = NativeStackNavigationProp<RootStackParamList>;

export default function VideoConferenceRoomScreen() {
  const route = useRoute<RouteParams>();
  const navigation = useNavigation<NavigationProp>();
  const { meetingLink, meetingId } = route.params;
  const webViewRef = useRef<WebView>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [hasError, setHasError] = useState(false);

  const handleEndCall = () => {
    Alert.alert(
      'Quitter la vidéoconférence',
      'Êtes-vous sûr de vouloir quitter la vidéoconférence ?',
      [
        {
          text: 'Annuler',
          style: 'cancel',
        },
        {
          text: 'Quitter',
          style: 'destructive',
          onPress: () => navigation.goBack(),
        },
      ]
    );
  };

  // Inject custom CSS to hide Jitsi branding and improve mobile UX
  const injectedJavaScript = `
    (function() {
      // Wait for Jitsi to load
      const interval = setInterval(() => {
        const toolbar = document.querySelector('.toolbox-content');
        if (toolbar) {
          clearInterval(interval);

          // Hide watermark/branding
          const watermark = document.querySelector('.watermark');
          if (watermark) watermark.style.display = 'none';

          // Make toolbar always visible on mobile
          if (toolbar) {
            toolbar.style.visibility = 'visible';
            toolbar.style.opacity = '1';
          }

          console.log('Jitsi customization applied');
        }
      }, 500);

      // Timeout after 10 seconds
      setTimeout(() => clearInterval(interval), 10000);
    })();
    true;
  `;

  const handleLoadEnd = () => {
    setIsLoading(false);
    setHasError(false);
  };

  const handleError = () => {
    setIsLoading(false);
    setHasError(true);
    Alert.alert(
      'Erreur de chargement',
      'Impossible de charger la vidéoconférence. Vérifiez votre connexion internet.',
      [
        {
          text: 'Réessayer',
          onPress: () => {
            setIsLoading(true);
            setHasError(false);
            webViewRef.current?.reload();
          },
        },
        {
          text: 'Quitter',
          style: 'cancel',
          onPress: () => navigation.goBack(),
        },
      ]
    );
  };

  return (
    <View style={styles.container}>
      {/* Loading Indicator */}
      {isLoading && (
        <View style={styles.loadingContainer}>
          <ActivityIndicator size="large" color="#3b82f6" />
          <Text style={styles.loadingText}>Connexion à la vidéoconférence...</Text>
          <Text style={styles.meetingIdText}>ID: {meetingId}</Text>
        </View>
      )}

      {/* Error View */}
      {hasError && (
        <View style={styles.errorContainer}>
          <Text style={styles.errorIcon}>❌</Text>
          <Text style={styles.errorTitle}>Erreur de connexion</Text>
          <Text style={styles.errorText}>
            Impossible de rejoindre la vidéoconférence
          </Text>
        </View>
      )}

      {/* WebView for Jitsi Meet */}
      <WebView
        ref={webViewRef}
        source={{ uri: meetingLink }}
        style={styles.webview}
        javaScriptEnabled
        domStorageEnabled
        mediaPlaybackRequiresUserAction={false}
        allowsInlineMediaPlayback
        injectedJavaScript={injectedJavaScript}
        onLoadEnd={handleLoadEnd}
        onError={handleError}
        // Allow camera and microphone permissions
        mediaCapturePermissionGrantType="grant"
        // Performance optimizations
        androidHardwareAccelerationDisabled={false}
        cacheEnabled
      />

      {/* End Call Button (Always visible) */}
      {!isLoading && !hasError && (
        <View style={styles.controlsContainer}>
          <TouchableOpacity style={styles.endCallButton} onPress={handleEndCall}>
            <Text style={styles.endCallIcon}>📞</Text>
            <Text style={styles.endCallText}>Quitter</Text>
          </TouchableOpacity>
        </View>
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#000',
  },
  webview: {
    flex: 1,
  },
  loadingContainer: {
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    bottom: 0,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#1f2937',
    zIndex: 10,
  },
  loadingText: {
    marginTop: 16,
    fontSize: 16,
    color: '#fff',
    fontWeight: '500',
  },
  meetingIdText: {
    marginTop: 8,
    fontSize: 12,
    color: '#9ca3af',
  },
  errorContainer: {
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    bottom: 0,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#1f2937',
    padding: 32,
    zIndex: 10,
  },
  errorIcon: {
    fontSize: 64,
    marginBottom: 16,
  },
  errorTitle: {
    fontSize: 20,
    fontWeight: '600',
    color: '#fff',
    marginBottom: 8,
  },
  errorText: {
    fontSize: 14,
    color: '#9ca3af',
    textAlign: 'center',
  },
  controlsContainer: {
    position: 'absolute',
    bottom: 32,
    left: 0,
    right: 0,
    alignItems: 'center',
    zIndex: 5,
  },
  endCallButton: {
    backgroundColor: '#ef4444',
    borderRadius: 50,
    paddingVertical: 16,
    paddingHorizontal: 32,
    flexDirection: 'row',
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.3,
    shadowRadius: 8,
    elevation: 8,
  },
  endCallIcon: {
    fontSize: 24,
    marginRight: 8,
  },
  endCallText: {
    fontSize: 18,
    fontWeight: '700',
    color: '#fff',
  },
});
