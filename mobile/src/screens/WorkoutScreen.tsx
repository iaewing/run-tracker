import React, { useState, useEffect } from 'react';
import { View, Text, StyleSheet, TouchableOpacity, ScrollView } from 'react-native';

const WorkoutScreen = ({ navigation }: any) => {
  const [isActive, setIsActive] = useState(false);
  const [elapsedTime, setElapsedTime] = useState(0);
  const [currentStats, setCurrentStats] = useState({
    distance: 0,
    pace: '0:00',
    heartRate: 0,
  });

  useEffect(() => {
    let interval: NodeJS.Timeout;
    if (isActive) {
      interval = setInterval(() => {
        setElapsedTime(time => time + 1);
      }, 1000);
    }
    return () => clearInterval(interval);
  }, [isActive]);

  const formatTime = (seconds: number) => {
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    const secs = seconds % 60;
    return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
  };

  const handleStartStop = () => {
    setIsActive(!isActive);
  };

  const handleEndWorkout = () => {
    setIsActive(false);
    // TODO: Save workout to local storage and sync
    navigation.navigate('Home');
  };

  return (
    <ScrollView style={styles.container}>
      <View style={styles.header}>
        <TouchableOpacity onPress={() => navigation.goBack()}>
          <Text style={styles.backButton}>←</Text>
        </TouchableOpacity>
        <Text style={styles.title}>Active Workout</Text>
        <View style={styles.placeholder} />
      </View>

      <View style={styles.mainTimer}>
        <Text style={styles.timeText}>{formatTime(elapsedTime)}</Text>
        <Text style={styles.workoutType}>Outdoor Run</Text>
      </View>

      <View style={styles.statsContainer}>
        <View style={styles.statCard}>
          <Text style={styles.statValue}>{currentStats.distance.toFixed(2)}</Text>
          <Text style={styles.statLabel}>Miles</Text>
        </View>
        <View style={styles.statCard}>
          <Text style={styles.statValue}>{currentStats.pace}</Text>
          <Text style={styles.statLabel}>Pace</Text>
        </View>
        <View style={styles.statCard}>
          <Text style={styles.statValue}>{currentStats.heartRate}</Text>
          <Text style={styles.statLabel}>BPM</Text>
        </View>
      </View>

      <View style={styles.controlsContainer}>
        <TouchableOpacity 
          style={[styles.controlButton, styles.pauseButton]}
          onPress={handleStartStop}
        >
          <Text style={styles.controlButtonText}>
            {isActive ? 'Pause' : 'Resume'}
          </Text>
        </TouchableOpacity>

        <TouchableOpacity 
          style={[styles.controlButton, styles.endButton]}
          onPress={handleEndWorkout}
        >
          <Text style={styles.controlButtonText}>End Workout</Text>
        </TouchableOpacity>
      </View>

      <View style={styles.additionalInfo}>
        <Text style={styles.sectionTitle}>Live Data</Text>
        <View style={styles.dataRow}>
          <Text style={styles.dataLabel}>GPS Status:</Text>
          <Text style={styles.dataValue}>Connected (3m accuracy)</Text>
        </View>
        <View style={styles.dataRow}>
          <Text style={styles.dataLabel}>Heart Rate Monitor:</Text>
          <Text style={styles.dataValue}>Connected</Text>
        </View>
        <View style={styles.dataRow}>
          <Text style={styles.dataLabel}>Elevation:</Text>
          <Text style={styles.dataValue}>245m</Text>
        </View>
      </View>
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#000',
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    padding: 20,
    paddingTop: 60,
  },
  backButton: {
    fontSize: 24,
    color: '#fff',
    fontWeight: 'bold',
  },
  title: {
    fontSize: 18,
    fontWeight: '600',
    color: '#fff',
  },
  placeholder: {
    width: 24,
  },
  mainTimer: {
    alignItems: 'center',
    paddingVertical: 40,
  },
  timeText: {
    fontSize: 64,
    fontWeight: '200',
    color: '#fff',
    marginBottom: 8,
  },
  workoutType: {
    fontSize: 16,
    color: '#999',
  },
  statsContainer: {
    flexDirection: 'row',
    justifyContent: 'space-around',
    paddingHorizontal: 20,
    marginBottom: 40,
  },
  statCard: {
    alignItems: 'center',
    backgroundColor: '#1a1a1a',
    padding: 20,
    borderRadius: 16,
    minWidth: 80,
  },
  statValue: {
    fontSize: 24,
    fontWeight: '600',
    color: '#fff',
    marginBottom: 4,
  },
  statLabel: {
    fontSize: 12,
    color: '#999',
  },
  controlsContainer: {
    flexDirection: 'row',
    justifyContent: 'space-around',
    paddingHorizontal: 20,
    marginBottom: 40,
  },
  controlButton: {
    paddingVertical: 16,
    paddingHorizontal: 32,
    borderRadius: 25,
    minWidth: 120,
    alignItems: 'center',
  },
  pauseButton: {
    backgroundColor: '#333',
  },
  endButton: {
    backgroundColor: '#FF3B30',
  },
  controlButtonText: {
    fontSize: 16,
    fontWeight: '600',
    color: '#fff',
  },
  additionalInfo: {
    paddingHorizontal: 20,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: '600',
    color: '#fff',
    marginBottom: 16,
  },
  dataRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 8,
    borderBottomWidth: 1,
    borderBottomColor: '#333',
  },
  dataLabel: {
    fontSize: 14,
    color: '#999',
  },
  dataValue: {
    fontSize: 14,
    color: '#fff',
  },
});

export default WorkoutScreen;
