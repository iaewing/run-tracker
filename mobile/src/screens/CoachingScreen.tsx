import React, { useState } from 'react';
import { View, Text, StyleSheet, ScrollView, TouchableOpacity, TextInput } from 'react-native';

const CoachingScreen = ({ navigation }: any) => {
  const [message, setMessage] = useState('');
  const [isLoading, setIsLoading] = useState(false);

  const mockAIResponses = [
    {
      type: 'insight',
      content: 'Based on your last 3 runs, your pace has improved by 15 seconds per mile. Great progress!',
      timestamp: '2 hours ago',
    },
    {
      type: 'recommendation',
      content: 'Consider adding a recovery run tomorrow. Your heart rate variability suggests you\'re ready for moderate intensity.',
      timestamp: '1 day ago',
    },
    {
      type: 'analysis',
      content: 'Your running form shows slight asymmetry in cadence. Focus on maintaining 180 steps per minute on both feet.',
      timestamp: '2 days ago',
    },
  ];

  const handleSendMessage = async () => {
    if (!message.trim()) return;

    setIsLoading(true);
    // TODO: Implement AI coaching API call
    setTimeout(() => {
      setIsLoading(false);
      setMessage('');
    }, 1000);
  };

  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <TouchableOpacity onPress={() => navigation.goBack()}>
          <Text style={styles.backButton}>←</Text>
        </TouchableOpacity>
        <Text style={styles.title}>AI Coach</Text>
        <View style={styles.placeholder} />
      </View>

      <ScrollView style={styles.messagesContainer}>
        <View style={styles.welcomeSection}>
          <Text style={styles.welcomeTitle}>Your Running Coach</Text>
          <Text style={styles.welcomeSubtitle}>
            I analyze your workouts and provide personalized training insights
          </Text>
        </View>

        {mockAIResponses.map((response, index) => (
          <View key={index} style={styles.messageCard}>
            <View style={styles.messageHeader}>
              <View style={[styles.avatar, styles.aiAvatar]}>
                <Text style={styles.avatarText}>AI</Text>
              </View>
              <View style={styles.messageMeta}>
                <Text style={styles.messageType}>
                  {response.type.charAt(0).toUpperCase() + response.type.slice(1)}
                </Text>
                <Text style={styles.timestamp}>{response.timestamp}</Text>
              </View>
            </View>
            <Text style={styles.messageContent}>{response.content}</Text>
          </View>
        ))}

        <View style={styles.quickActions}>
          <Text style={styles.sectionTitle}>Quick Actions</Text>
          <View style={styles.actionButtons}>
            <TouchableOpacity style={styles.quickButton}>
              <Text style={styles.quickButtonText}>Analyze Last Run</Text>
            </TouchableOpacity>
            <TouchableOpacity style={styles.quickButton}>
              <Text style={styles.quickButtonText}>Training Plan</Text>
            </TouchableOpacity>
            <TouchableOpacity style={styles.quickButton}>
              <Text style={styles.quickButtonText}>Injury Risk</Text>
            </TouchableOpacity>
          </View>
        </View>
      </ScrollView>

      <View style={styles.inputContainer}>
        <TextInput
          style={styles.textInput}
          value={message}
          onChangeText={setMessage}
          placeholder="Ask about your training..."
          multiline
          maxLength={500}
        />
        <TouchableOpacity 
          style={[styles.sendButton, (!message.trim() || isLoading) && styles.sendButtonDisabled]}
          onPress={handleSendMessage}
          disabled={!message.trim() || isLoading}
        >
          <Text style={styles.sendButtonText}>
            {isLoading ? '...' : 'Send'}
          </Text>
        </TouchableOpacity>
      </View>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    padding: 20,
    backgroundColor: '#fff',
    borderBottomWidth: 1,
    borderBottomColor: '#e0e0e0',
  },
  backButton: {
    fontSize: 24,
    color: '#007AFF',
    fontWeight: 'bold',
  },
  title: {
    fontSize: 18,
    fontWeight: '600',
    color: '#333',
  },
  placeholder: {
    width: 24,
  },
  messagesContainer: {
    flex: 1,
    padding: 20,
  },
  welcomeSection: {
    backgroundColor: '#007AFF',
    padding: 20,
    borderRadius: 12,
    marginBottom: 20,
    alignItems: 'center',
  },
  welcomeTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#fff',
    marginBottom: 8,
  },
  welcomeSubtitle: {
    fontSize: 14,
    color: '#fff',
    textAlign: 'center',
    opacity: 0.9,
  },
  messageCard: {
    backgroundColor: '#fff',
    padding: 16,
    borderRadius: 12,
    marginBottom: 12,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  messageHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 12,
  },
  avatar: {
    width: 40,
    height: 40,
    borderRadius: 20,
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 12,
  },
  aiAvatar: {
    backgroundColor: '#007AFF',
  },
  avatarText: {
    fontSize: 14,
    fontWeight: 'bold',
    color: '#fff',
  },
  messageMeta: {
    flex: 1,
  },
  messageType: {
    fontSize: 14,
    fontWeight: '600',
    color: '#333',
    marginBottom: 2,
  },
  timestamp: {
    fontSize: 12,
    color: '#999',
  },
  messageContent: {
    fontSize: 14,
    lineHeight: 20,
    color: '#333',
  },
  quickActions: {
    marginTop: 20,
  },
  sectionTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#333',
    marginBottom: 12,
  },
  actionButtons: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  quickButton: {
    backgroundColor: '#fff',
    paddingVertical: 8,
    paddingHorizontal: 16,
    borderRadius: 20,
    borderWidth: 1,
    borderColor: '#007AFF',
  },
  quickButtonText: {
    fontSize: 12,
    color: '#007AFF',
    fontWeight: '500',
  },
  inputContainer: {
    flexDirection: 'row',
    padding: 20,
    backgroundColor: '#fff',
    borderTopWidth: 1,
    borderTopColor: '#e0e0e0',
    alignItems: 'flex-end',
  },
  textInput: {
    flex: 1,
    borderWidth: 1,
    borderColor: '#ddd',
    borderRadius: 20,
    paddingHorizontal: 16,
    paddingVertical: 12,
    marginRight: 12,
    maxHeight: 100,
    fontSize: 14,
  },
  sendButton: {
    backgroundColor: '#007AFF',
    paddingHorizontal: 20,
    paddingVertical: 12,
    borderRadius: 20,
    minWidth: 60,
    alignItems: 'center',
  },
  sendButtonDisabled: {
    backgroundColor: '#ccc',
  },
  sendButtonText: {
    color: '#fff',
    fontWeight: '600',
  },
});

export default CoachingScreen;
