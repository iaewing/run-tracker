import React, { createContext, useContext, useState, useEffect } from 'react';
import { PowerSyncDatabase } from '@journeyapps/powersync-sdk';

const PowerSyncContext = createContext<any>(null);

export const usePowerSync = () => {
  const context = useContext(PowerSyncContext);
  if (!context) {
    throw new Error('usePowerSync must be used within PowerSyncProvider');
  }
  return context;
};

interface PowerSyncProviderProps {
  children: React.ReactNode;
}

export const PowerSyncProvider: React.FC<PowerSyncProviderProps> = ({ children }) => {
  const [powerSync, setPowerSync] = useState<PowerSyncDatabase | null>(null);
  const [isReady, setIsReady] = useState(false);

  useEffect(() => {
    const initializePowerSync = async () => {
      try {
        const db = new PowerSyncDatabase({
          database: {
            dbFilename: 'runtracker.db',
          },
          backendConnector: {
            // TODO: Configure Laravel Cloud backend connector
            fetchCredentials: async () => {
              return {
                endpoint: 'https://your-laravel-cloud.app/powersync',
                token: 'your-token',
                expiresAt: new Date(Date.now() + 3600000).toISOString(),
              };
            },
          },
        });

        await db.init();
        setPowerSync(db);
        setIsReady(true);
      } catch (error) {
        console.error('Failed to initialize PowerSync:', error);
      }
    };

    initializePowerSync();
  }, []);

  const value = {
    powerSync,
    isReady,
  };

  return (
    <PowerSyncContext.Provider value={value}>
      {children}
    </PowerSyncContext.Provider>
  );
};
