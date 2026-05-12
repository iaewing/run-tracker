import React, { createContext, useContext, useState, useEffect } from 'react';
import HealthKit, { HealthKitPermissions } from 'react-native-health';

const HealthKitContext = createContext<any>(null);

export const useHealthKit = () => {
  const context = useContext(HealthKitContext);
  if (!context) {
    throw new Error('useHealthKit must be used within HealthKitProvider');
  }
  return context;
};

interface HealthKitProviderProps {
  children: React.ReactNode;
}

export const HealthKitProvider: React.FC<HealthKitProviderProps> = ({ children }) => {
  const [isAuthorized, setIsAuthorized] = useState(false);
  const [isInitialized, setIsInitialized] = useState(false);

  const permissions: HealthKitPermissions = {
    permissions: {
      read: [
        HealthKit.Constants.Permissions.HeartRate,
        HealthKit.Constants.Permissions.Steps,
        HealthKit.Constants.Permissions.DistanceWalkingRunning,
        HealthKit.Constants.Permissions.ActiveEnergyBurned,
        HealthKit.Constants.Permissions.Workout,
      ],
      write: [
        HealthKit.Constants.Permissions.Workout,
        HealthKit.Constants.Permissions.HeartRate,
        HealthKit.Constants.Permissions.DistanceWalkingRunning,
      ],
    },
  };

  useEffect(() => {
    const initializeHealthKit = async () => {
      try {
        const isAvailable = HealthKit.isAvailable;
        if (!isAvailable) {
          console.log('HealthKit is not available on this device');
          return;
        }

        const authorized = await HealthKit.initHealthKit(permissions);
        setIsAuthorized(authorized);
        setIsInitialized(true);
      } catch (error) {
        console.error('Failed to initialize HealthKit:', error);
        setIsInitialized(true);
      }
    };

    initializeHealthKit();
  }, []);

  const saveWorkout = async (workoutData: any) => {
    if (!isAuthorized) {
      throw new Error('HealthKit not authorized');
    }

    try {
      const options = {
        type: HealthKit.Constants.WorkoutType.Running,
        startDate: workoutData.startDate,
        endDate: workoutData.endDate,
        energyBurned: workoutData.calories,
        energyBurnedUnit: HealthKit.Constants.EnergyUnit.kilocalorie,
        distance: workoutData.distance,
        distanceUnit: HealthKit.Constants.DistanceUnit.meter,
      };

      await HealthKit.saveWorkout(options);
    } catch (error) {
      console.error('Failed to save workout to HealthKit:', error);
      throw error;
    }
  };

  const getRecentWorkouts = async (startDate: Date, endDate: Date) => {
    if (!isAuthorized) {
      throw new Error('HealthKit not authorized');
    }

    try {
      const options = {
        type: HealthKit.Constants.WorkoutType.Running,
        startDate: startDate.toISOString(),
        endDate: endDate.toISOString(),
      };

      return await HealthKit.getWorkouts(options);
    } catch (error) {
      console.error('Failed to fetch workouts from HealthKit:', error);
      throw error;
    }
  };

  const value = {
    isInitialized,
    isAuthorized,
    saveWorkout,
    getRecentWorkouts,
  };

  return (
    <HealthKitContext.Provider value={value}>
      {children}
    </HealthKitContext.Provider>
  );
};
