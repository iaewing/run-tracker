import React from 'react';
import { View, Text, StyleSheet, ScrollView, TouchableOpacity } from 'react-native';

const HistoryScreen = ({ navigation }: any) => {
  const mockWorkouts = [
    {
      id: 1,
      date: '2024-01-15',
      title: 'Morning Run',
      distance: 5.2,
      duration: '42:18',
      pace: '8:07',
      avgHeartRate: 145,
      calories: 320,
    },
    {
      id: 2,
      date: '2024-01-14',
      title: 'Interval Training',
      distance: 3.8,
      duration: '28:45',
      pace: '7:34',
      avgHeartRate: 162,
      calories: 280,
    },
    {
      id: 3,
      date: '2024-01-13',
      title: 'Easy Recovery Run',
      distance: 4.1,
      duration: '38:20',
      pace: '9:21',
      avgHeartRate: 128,
      calories: 240,
    },
  ];

  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
      weekday: 'short', 
      month: 'short', 
      day: 'numeric' 
    });
  };

  return (
    <ScrollView style={styles.container}>
      <View style={styles.header}>
        <TouchableOpacity onPress={() => navigation.goBack()}>
          <Text style={styles.backButton}>←</Text>
        </TouchableOpacity>
        <Text style={styles.title}>Workout History</Text>
        <View style={styles.placeholder} />
      </View>

      <View style={styles.summaryContainer}>
        <View style={styles.summaryCard}>
          <Text style={styles.summaryNumber}>28.4</Text>
          <Text style={styles.summaryLabel}>Total Miles</Text>
        </View>
        <View style={styles.summaryCard}>
          <Text style={styles.summaryNumber}>7</Text>
          <Text style={styles.summaryLabel}>Workouts</Text>
        </View>
        <View style={styles.summaryCard}>
          <Text style={styles.summaryNumber}>8:23</Text>
          <Text style={styles.summaryLabel}>Avg Pace</Text>
        </View>
      </View>

      <View style={styles.workoutsContainer}>
        <Text style={styles.sectionTitle}>Recent Workouts</Text>
        {mockWorkouts.map((workout) => (
          <TouchableOpacity 
            key={workout.id} 
            style={styles.workoutCard}
            onPress={() => {
              // TODO: Navigate to workout details
            }}
          >
            <View style={styles.workoutHeader}>
              <View>
                <Text style={styles.workoutTitle}>{workout.title}</Text>
                <Text style={styles.workoutDate}>{formatDate(workout.date)}</Text>
              </View>
              <Text style={styles.workoutDuration}>{workout.duration}</Text>
            </View>
            
            <View style={styles.workoutStats}>
              <View style={styles.stat}>
                <Text style={styles.statValue}>{workout.distance}</Text>
                <Text style={styles.statLabel}>miles</Text>
              </View>
              <View style={styles.stat}>
                <Text style={styles.statValue}>{workout.pace}</Text>
                <Text style={styles.statLabel}>pace</Text>
              </View>
              <View style={styles.stat}>
                <Text style={styles.statValue}>{workout.avgHeartRate}</Text>
                <Text style={styles.statLabel}>avg BPM</Text>
              </View>
              <View style={styles.stat}>
                <Text style={styles.statValue}>{workout.calories}</Text>
                <Text style={styles.statLabel}>calories</Text>
              </View>
            </View>
          </TouchableOpacity>
        ))}
      </View>

      <View style={styles.exportContainer}>
        <TouchableOpacity style={styles.exportButton}>
          <Text style={styles.exportButtonText}>Export All Data</Text>
        </TouchableOpacity>
      </View>
    </ScrollView>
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
  summaryContainer: {
    flexDirection: 'row',
    padding: 20,
    justifyContent: 'space-between',
  },
  summaryCard: {
    flex: 1,
    backgroundColor: '#fff',
    padding: 16,
    borderRadius: 12,
    alignItems: 'center',
    marginHorizontal: 5,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  summaryNumber: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#007AFF',
    marginBottom: 4,
  },
  summaryLabel: {
    fontSize: 12,
    color: '#666',
  },
  workoutsContainer: {
    padding: 20,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: '600',
    color: '#333',
    marginBottom: 16,
  },
  workoutCard: {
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
  workoutHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    marginBottom: 12,
  },
  workoutTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#333',
    marginBottom: 4,
  },
  workoutDate: {
    fontSize: 14,
    color: '#666',
  },
  workoutDuration: {
    fontSize: 16,
    fontWeight: '600',
    color: '#007AFF',
  },
  workoutStats: {
    flexDirection: 'row',
    justifyContent: 'space-between',
  },
  stat: {
    alignItems: 'center',
  },
  statValue: {
    fontSize: 14,
    fontWeight: '600',
    color: '#333',
    marginBottom: 2,
  },
  statLabel: {
    fontSize: 11,
    color: '#999',
  },
  exportContainer: {
    padding: 20,
    paddingTop: 0,
  },
  exportButton: {
    backgroundColor: '#007AFF',
    padding: 16,
    borderRadius: 12,
    alignItems: 'center',
  },
  exportButtonText: {
    fontSize: 16,
    fontWeight: '600',
    color: '#fff',
  },
});

export default HistoryScreen;
