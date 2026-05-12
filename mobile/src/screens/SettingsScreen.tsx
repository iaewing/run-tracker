import React, { useState } from 'react';
import { View, Text, StyleSheet, ScrollView, TouchableOpacity, Switch } from 'react-native';

const SettingsScreen = ({ navigation }: any) => {
  const [healthKitEnabled, setHealthKitEnabled] = useState(true);
  const [notificationsEnabled, setNotificationsEnabled] = useState(true);
  const [autoSyncEnabled, setAutoSyncEnabled] = useState(true);
  const [locationEnabled, setLocationEnabled] = useState(true);

  const SettingItem = ({ 
    title, 
    subtitle, 
    value, 
    onToggle, 
    showChevron = false 
  }: {
    title: string;
    subtitle?: string;
    value?: boolean;
    onToggle?: (value: boolean) => void;
    showChevron?: boolean;
  }) => (
    <View style={styles.settingItem}>
      <View style={styles.settingContent}>
        <Text style={styles.settingTitle}>{title}</Text>
        {subtitle && <Text style={styles.settingSubtitle}>{subtitle}</Text>}
      </View>
      {onToggle ? (
        <Switch
          value={value}
          onValueChange={onToggle}
          trackColor={{ false: '#767577', true: '#007AFF' }}
          thumbColor={value ? '#fff' : '#f4f3f4'}
        />
      ) : showChevron ? (
        <Text style={styles.chevron}>›</Text>
      ) : null}
    </View>
  );

  return (
    <ScrollView style={styles.container}>
      <View style={styles.header}>
        <TouchableOpacity onPress={() => navigation.goBack()}>
          <Text style={styles.backButton}>←</Text>
        </TouchableOpacity>
        <Text style={styles.title}>Settings</Text>
        <View style={styles.placeholder} />
      </View>

      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Health & Fitness</Text>
        <SettingItem
          title="HealthKit Integration"
          subtitle="Sync workouts and health data with Apple Health"
          value={healthKitEnabled}
          onToggle={setHealthKitEnabled}
        />
        <SettingItem
          title="Heart Rate Monitor"
          subtitle="Connect Bluetooth heart rate sensors"
          showChevron
        />
        <SettingItem
          title="Location Services"
          subtitle="Required for GPS tracking during runs"
          value={locationEnabled}
          onToggle={setLocationEnabled}
        />
      </View>

      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Device Sync</Text>
        <SettingItem
          title="UnaWatch Connection"
          subtitle="Manage your running watch connection"
          showChevron
        />
        <SettingItem
          title="Auto Sync"
          subtitle="Automatically sync workouts when connected"
          value={autoSyncEnabled}
          onToggle={setAutoSyncEnabled}
        />
        <SettingItem
          title="Sync Over"
          subtitle="Wi-Fi only"
          showChevron
        />
      </View>

      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Notifications</Text>
        <SettingItem
          title="Workout Reminders"
          subtitle="Get notified about scheduled workouts"
          value={notificationsEnabled}
          onToggle={setNotificationsEnabled}
        />
        <SettingItem
          title="AI Coaching Insights"
          subtitle="Weekly analysis and recommendations"
          showChevron
        />
        <SettingItem
          title="Achievement Alerts"
          subtitle="Celebrate your milestones"
          showChevron
        />
      </View>

      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Data & Privacy</Text>
        <SettingItem
          title="Export Data"
          subtitle="Download all your workout data"
          showChevron
        />
        <SettingItem
          title="Privacy Policy"
          showChevron
        />
        <SettingItem
          title="Clear Cache"
          subtitle="Free up storage space"
          showChevron
        />
      </View>

      <View style={styles.section}>
        <Text style={styles.sectionTitle}>About</Text>
        <View style={styles.settingItem}>
          <View style={styles.settingContent}>
            <Text style={styles.settingTitle}>Version</Text>
            <Text style={styles.settingSubtitle}>1.0.0</Text>
          </View>
        </View>
        <SettingItem
          title="Help & Support"
          showChevron
        />
        <SettingItem
          title="Rate This App"
          showChevron
        />
      </View>

      <View style={styles.signOutContainer}>
        <TouchableOpacity style={styles.signOutButton}>
          <Text style={styles.signOutText}>Sign Out</Text>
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
  section: {
    backgroundColor: '#fff',
    marginBottom: 20,
  },
  sectionTitle: {
    fontSize: 14,
    fontWeight: '600',
    color: '#666',
    paddingHorizontal: 20,
    paddingTop: 20,
    paddingBottom: 8,
    textTransform: 'uppercase',
  },
  settingItem: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 20,
    paddingVertical: 16,
    borderBottomWidth: 1,
    borderBottomColor: '#f0f0f0',
  },
  settingContent: {
    flex: 1,
    marginRight: 16,
  },
  settingTitle: {
    fontSize: 16,
    color: '#333',
    marginBottom: 2,
  },
  settingSubtitle: {
    fontSize: 14,
    color: '#666',
  },
  chevron: {
    fontSize: 20,
    color: '#c7c7cc',
    fontWeight: 'bold',
  },
  signOutContainer: {
    padding: 20,
    paddingBottom: 40,
  },
  signOutButton: {
    backgroundColor: '#FF3B30',
    padding: 16,
    borderRadius: 12,
    alignItems: 'center',
  },
  signOutText: {
    fontSize: 16,
    fontWeight: '600',
    color: '#fff',
  },
});

export default SettingsScreen;
