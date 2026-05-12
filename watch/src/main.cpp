#include "unawatch_system.h"
#include "gps_manager.h"
#include "heart_rate_monitor.h"
#include "fit_generator.h"
#include "display_manager.h"
#include "ble_service.h"
#include <cstdint>

// UnaWatch Main Application
// This is the entry point for the embedded watch application

class UnaWatchApp {
private:
    SystemManager* system;
    GPSManager* gps;
    HeartRateMonitor* hrm;
    FITGenerator* fitGen;
    DisplayManager* display;
    BLEService* ble;
    
    enum class AppState {
        IDLE,
        WORKOUT_ACTIVE,
        WORKOUT_PAUSED,
        SYNC_MODE
    };
    
    AppState currentState;
    uint32_t workoutStartTime;
    uint32_t workoutDuration;
    float totalDistance;
    uint16_t avgHeartRate;
    
public:
    UnaWatchApp() : 
        currentState(AppState::IDLE),
        workoutStartTime(0),
        workoutDuration(0),
        totalDistance(0.0f),
        avgHeartRate(0) {}
    
    bool initialize() {
        // Initialize system components
        system = SystemManager::getInstance();
        if (!system->initialize()) {
            return false;
        }
        
        // Initialize hardware managers
        gps = GPSManager::getInstance();
        hrm = HeartRateMonitor::getInstance();
        display = DisplayManager::getInstance();
        ble = BLEService::getInstance();
        
        // Initialize FIT file generator
        fitGen = new FITGenerator();
        
        // Start background services
        gps->start();
        hrm->start();
        ble->start();
        
        // Initialize display
        display->initialize();
        showIdleScreen();
        
        return true;
    }
    
    void run() {
        while (true) {
            // Handle button presses
            handleButtonInput();
            
            // Update current state
            updateCurrentState();
            
            // Refresh display
            updateDisplay();
            
            // Process BLE connections
            ble->processEvents();
            
            // Power management
            system->managePower();
            
            // Small delay to prevent busy waiting
            system->delay(100); // 100ms
        }
    }
    
private:
    void handleButtonInput() {
        ButtonEvent event = system->getButtonEvent();
        
        switch (currentState) {
            case AppState::IDLE:
                if (event == ButtonEvent::LONG_PRESS) {
                    startWorkout();
                } else if (event == ButtonEvent::DOUBLE_PRESS) {
                    enterSyncMode();
                }
                break;
                
            case AppState::WORKOUT_ACTIVE:
                if (event == ButtonEvent::SINGLE_PRESS) {
                    pauseWorkout();
                } else if (event == ButtonEvent::LONG_PRESS) {
                    stopWorkout();
                }
                break;
                
            case AppState::WORKOUT_PAUSED:
                if (event == ButtonEvent::SINGLE_PRESS) {
                    resumeWorkout();
                } else if (event == ButtonEvent::LONG_PRESS) {
                    stopWorkout();
                }
                break;
                
            case AppState::SYNC_MODE:
                if (event == ButtonEvent::SINGLE_PRESS) {
                    exitSyncMode();
                }
                break;
        }
    }
    
    void updateCurrentState() {
        switch (currentState) {
            case AppState::WORKOUT_ACTIVE:
                workoutDuration = system->getMillis() - workoutStartTime;
                updateWorkoutStats();
                break;
                
            case AppState::SYNC_MODE:
                // Handle sync operations
                processSyncRequests();
                break;
                
            default:
                break;
        }
    }
    
    void updateDisplay() {
        switch (currentState) {
            case AppState::IDLE:
                showIdleScreen();
                break;
                
            case AppState::WORKOUT_ACTIVE:
                showWorkoutScreen();
                break;
                
            case AppState::WORKOUT_PAUSED:
                showPausedScreen();
                break;
                
            case AppState::SYNC_MODE:
                showSyncScreen();
                break;
        }
    }
    
    void startWorkout() {
        currentState = AppState::WORKOUT_ACTIVE;
        workoutStartTime = system->getMillis();
        totalDistance = 0.0f;
        avgHeartRate = 0;
        
        // Start new FIT file
        fitGen->startWorkout(FIT_WORKOUT_TYPE_RUNNING);
        
        // Get GPS fix
        gps->requestFix();
        
        display->showMessage("Workout Started");
    }
    
    void pauseWorkout() {
        if (currentState == AppState::WORKOUT_ACTIVE) {
            currentState = AppState::WORKOUT_PAUSED;
            fitGen->pauseWorkout();
            display->showMessage("Workout Paused");
        }
    }
    
    void resumeWorkout() {
        if (currentState == AppState::WORKOUT_PAUSED) {
            currentState = AppState::WORKOUT_ACTIVE;
            fitGen->resumeWorkout();
            display->showMessage("Workout Resumed");
        }
    }
    
    void stopWorkout() {
        if (currentState == AppState::WORKOUT_ACTIVE || 
            currentState == AppState::WORKOUT_PAUSED) {
            
            // Finalize FIT file
            fitGen->endWorkout();
            
            // Reset state
            currentState = AppState::IDLE;
            
            display->showMessage("Workout Complete");
            system->delay(2000);
            
            showIdleScreen();
        }
    }
    
    void enterSyncMode() {
        currentState = AppState::SYNC_MODE;
        ble->setDiscoverable(true);
        display->showMessage("Sync Mode");
    }
    
    void exitSyncMode() {
        currentState = AppState::IDLE;
        ble->setDiscoverable(false);
        showIdleScreen();
    }
    
    void updateWorkoutStats() {
        // Update distance from GPS
        GPSData gpsData = gps->getCurrentData();
        if (gpsData.isValid) {
            totalDistance += gpsData.distanceDelta;
        }
        
        // Update average heart rate
        uint16_t currentHR = hrm->getCurrentHeartRate();
        if (currentHR > 0) {
            avgHeartRate = (avgHeartRate + currentHR) / 2;
        }
        
        // Add data point to FIT file
        fitGen->addRecord(gpsData, currentHR, workoutDuration);
    }
    
    void processSyncRequests() {
        // Handle BLE file transfer requests
        if (ble->hasFileRequest()) {
            const auto& files = fitGen->getCompletedFiles();
            for (const auto& file : files) {
                ble->sendFile(file);
            }
        }
    }
    
    void showIdleScreen() {
        display->clear();
        display->drawText("UnaWatch", 64, 10, DisplayManager::LARGE);
        display->drawText("Ready", 64, 40, DisplayManager::MEDIUM);
        
        // Show time
        uint32_t time = system->getMillis();
        display->drawText(formatTime(time), 64, 70, DisplayManager::MEDIUM);
        
        // Show battery
        uint8_t battery = system->getBatteryLevel();
        display->drawText("Bat: " + std::to_string(battery) + "%", 64, 90, DisplayManager::SMALL);
    }
    
    void showWorkoutScreen() {
        display->clear();
        display->drawText("WORKOUT", 64, 10, DisplayManager::LARGE);
        
        // Show duration
        display->drawText(formatDuration(workoutDuration), 64, 35, DisplayManager::MEDIUM);
        
        // Show distance
        display->drawText(std::to_string(totalDistance).substr(0, 4) + " mi", 64, 55, DisplayManager::MEDIUM);
        
        // Show heart rate
        uint16_t currentHR = hrm->getCurrentHeartRate();
        display->drawText("HR: " + std::to_string(currentHR), 64, 75, DisplayManager::SMALL);
        
        // Show pace
        if (totalDistance > 0) {
            float pace = workoutDuration / (totalDistance * 60.0f); // minutes per mile
            display->drawText("Pace: " + formatPace(pace), 64, 90, DisplayManager::SMALL);
        }
    }
    
    void showPausedScreen() {
        display->clear();
        display->drawText("PAUSED", 64, 30, DisplayManager::LARGE);
        display->drawText(formatDuration(workoutDuration), 64, 55, DisplayManager::MEDIUM);
        display->drawText("Press to resume", 64, 80, DisplayManager::SMALL);
    }
    
    void showSyncScreen() {
        display->clear();
        display->drawText("SYNC MODE", 64, 20, DisplayManager::LARGE);
        display->drawText("Ready to transfer", 64, 45, DisplayManager::MEDIUM);
        display->drawText(ble->isConnected() ? "Connected" : "Waiting...", 64, 70, DisplayManager::SMALL);
    }
    
    // Utility functions
    std::string formatTime(uint32_t millis) {
        uint32_t seconds = millis / 1000;
        uint32_t minutes = (seconds % 3600) / 60;
        uint32_t hours = seconds / 3600;
        
        char buffer[16];
        snprintf(buffer, sizeof(buffer), "%02d:%02d", hours, minutes);
        return std::string(buffer);
    }
    
    std::string formatDuration(uint32_t millis) {
        uint32_t seconds = millis / 1000;
        uint32_t minutes = (seconds % 3600) / 60;
        uint32_t hours = seconds / 3600;
        uint32_t secs = seconds % 60;
        
        char buffer[16];
        if (hours > 0) {
            snprintf(buffer, sizeof(buffer), "%02d:%02d:%02d", hours, minutes, secs);
        } else {
            snprintf(buffer, sizeof(buffer), "%02d:%02d", minutes, secs);
        }
        return std::string(buffer);
    }
    
    std::string formatPace(float pace) {
        uint32_t minutes = static_cast<uint32_t>(pace);
        uint32_t seconds = static_cast<uint32_t>((pace - minutes) * 60);
        
        char buffer[16];
        snprintf(buffer, sizeof(buffer), "%d:%02d", minutes, seconds);
        return std::string(buffer);
    }
};

// Main entry point
int main() {
    UnaWatchApp app;
    
    if (!app.initialize()) {
        // Initialization failed - blink LED to indicate error
        SystemManager* system = SystemManager::getInstance();
        while (true) {
            system->setLED(true);
            system->delay(500);
            system->setLED(false);
            system->delay(500);
        }
    }
    
    app.run();
    
    return 0;
}
