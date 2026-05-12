import React, { createContext, useContext, useState, useEffect } from 'react';
import { BleManager, Device } from 'react-native-ble-plx';

const BLEContext = createContext<any>(null);

export const useBLE = () => {
  const context = useContext(BLEContext);
  if (!context) {
    throw new Error('useBLE must be used within BLEProvider');
  }
  return context;
};

interface BLEProviderProps {
  children: React.ReactNode;
}

export const BLEProvider: React.FC<BLEProviderProps> = ({ children }) => {
  const [bleManager] = useState(() => new BleManager());
  const [isScanning, setIsScanning] = useState(false);
  const [connectedDevice, setConnectedDevice] = useState<Device | null>(null);
  const [discoveredDevices, setDiscoveredDevices] = useState<Device[]>([]);

  useEffect(() => {
    return () => {
      bleManager.destroy();
    };
  }, [bleManager]);

  const startScan = async () => {
    if (isScanning) return;

    setIsScanning(true);
    setDiscoveredDevices([]);

    try {
      await bleManager.startDeviceScan(null, null, (error, device) => {
        if (error) {
          console.error('Scan error:', error);
          return;
        }

        if (device && device.name?.includes('UnaWatch')) {
          setDiscoveredDevices(prev => {
            const exists = prev.find(d => d.id === device.id);
            if (!exists) {
              return [...prev, device];
            }
            return prev;
          });
        }
      });
    } catch (error) {
      console.error('Failed to start scan:', error);
      setIsScanning(false);
    }
  };

  const stopScan = async () => {
    if (!isScanning) return;

    try {
      await bleManager.stopDeviceScan();
      setIsScanning(false);
    } catch (error) {
      console.error('Failed to stop scan:', error);
    }
  };

  const connectToDevice = async (device: Device) => {
    try {
      const connectedDevice = await bleManager.connectToDevice(device.id);
      await connectedDevice.discoverAllServicesAndCharacteristics();
      setConnectedDevice(connectedDevice);
      return connectedDevice;
    } catch (error) {
      console.error('Failed to connect to device:', error);
      throw error;
    }
  };

  const disconnectFromDevice = async () => {
    if (!connectedDevice) return;

    try {
      await bleManager.cancelDeviceConnection(connectedDevice.id);
      setConnectedDevice(null);
    } catch (error) {
      console.error('Failed to disconnect from device:', error);
    }
  };

  const syncWorkoutFiles = async () => {
    if (!connectedDevice) {
      throw new Error('No device connected');
    }

    try {
      // TODO: Implement FIT file transfer over BLE
      // This will involve:
      // 1. Discovering the file transfer service
      // 2. Requesting list of available .fit files
      // 3. Streaming each file to the mobile app
      // 4. Saving files to local storage for upload
      
      console.log('Starting FIT file sync...');
      
      // Placeholder implementation
      return [];
    } catch (error) {
      console.error('Failed to sync workout files:', error);
      throw error;
    }
  };

  const value = {
    bleManager,
    isScanning,
    connectedDevice,
    discoveredDevices,
    startScan,
    stopScan,
    connectToDevice,
    disconnectFromDevice,
    syncWorkoutFiles,
  };

  return (
    <BLEContext.Provider value={value}>
      {children}
    </BLEContext.Provider>
  );
};
