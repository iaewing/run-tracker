import React from 'react';
import { StatusBar } from 'expo-status-bar';
import { NavigationContainer } from '@react-navigation/native';
import { createStackNavigator } from '@react-navigation/stack';
import { SafeAreaProvider } from 'react-native-safe-area-context';
import { GestureHandlerRootView } from 'react-native-gesture-handler';

import { PowerSyncProvider } from './src/providers/PowerSyncProvider';
import { HealthKitProvider } from './src/providers/HealthKitProvider';
import { BLEProvider } from './src/providers/BLEProvider';

import HomeScreen from './src/screens/HomeScreen';
import WorkoutScreen from './src/screens/WorkoutScreen';
import HistoryScreen from './src/screens/HistoryScreen';
import CoachingScreen from './src/screens/CoachingScreen';
import SettingsScreen from './src/screens/SettingsScreen';

const Stack = createStackNavigator();

export default function App() {
  return (
    <GestureHandlerRootView style={{ flex: 1 }}>
      <SafeAreaProvider>
        <PowerSyncProvider>
          <HealthKitProvider>
            <BLEProvider>
              <NavigationContainer>
                <StatusBar style="auto" />
                <Stack.Navigator initialRouteName="Home">
                  <Stack.Screen 
                    name="Home" 
                    component={HomeScreen}
                    options={{ title: 'Run Tracker' }}
                  />
                  <Stack.Screen 
                    name="Workout" 
                    component={WorkoutScreen}
                    options={{ title: 'Active Workout' }}
                  />
                  <Stack.Screen 
                    name="History" 
                    component={HistoryScreen}
                    options={{ title: 'Workout History' }}
                  />
                  <Stack.Screen 
                    name="Coaching" 
                    component={CoachingScreen}
                    options={{ title: 'AI Coach' }}
                  />
                  <Stack.Screen 
                    name="Settings" 
                    component={SettingsScreen}
                    options={{ title: 'Settings' }}
                  />
                </Stack.Navigator>
              </NavigationContainer>
            </BLEProvider>
          </HealthKitProvider>
        </PowerSyncProvider>
      </SafeAreaProvider>
    </GestureHandlerRootView>
  );
}
