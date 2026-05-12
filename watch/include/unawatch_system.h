#ifndef UNAWATCH_SYSTEM_H
#define UNAWATCH_SYSTEM_H

#include <cstdint>
#include <string>

// System-level definitions and constants
#define UNAWATCH_VERSION_MAJOR 1
#define UNAWATCH_VERSION_MINOR 0
#define UNAWATCH_VERSION_PATCH 0

// Hardware constants
#define DISPLAY_WIDTH 128
#define DISPLAY_HEIGHT 128
#define SAMPLE_RATE_HZ 50
#define GPS_UPDATE_INTERVAL_MS 1000
#define HEART_RATE_UPDATE_INTERVAL_MS 500

// Button events
enum class ButtonEvent {
    NONE,
    SINGLE_PRESS,
    DOUBLE_PRESS,
    LONG_PRESS
};

// System states
enum class SystemState {
    INITIALIZING,
    RUNNING,
    LOW_POWER,
    CHARGING,
    ERROR
};

// GPS data structure
struct GPSData {
    bool isValid;
    float latitude;      // degrees
    float longitude;     // degrees
    float altitude;      // meters
    float speed;         // m/s
    float distanceDelta; // meters since last update
    uint32_t timestamp;  // milliseconds
    uint8_t satellites;  // number of satellites
    float hdop;          // horizontal dilution of precision
};

// Heart rate data
struct HeartRateData {
    uint16_t bpm;        // beats per minute
    bool isValid;
    uint32_t timestamp;  // milliseconds
    uint8_t rrInterval;  // RR interval in ms (if available)
};

// Display font sizes
enum class FontSize {
    SMALL,
    MEDIUM,
    LARGE
};

// System Manager class - handles core system functionality
class SystemManager {
private:
    static SystemManager* instance;
    SystemState currentState;
    uint32_t systemStartTime;
    
public:
    static SystemManager* getInstance();
    
    bool initialize();
    void managePower();
    
    // Timing functions
    uint32_t getMillis();
    uint32_t getMicros();
    void delay(uint32_t ms);
    
    // Button handling
    ButtonEvent getButtonEvent();
    void resetButtonEvent();
    
    // LED control
    void setLED(bool state);
    void blinkLED(uint32_t duration_ms);
    
    // Battery management
    uint8_t getBatteryLevel();
    bool isCharging();
    bool isLowBattery();
    
    // System state
    SystemState getSystemState();
    void setSystemState(SystemState state);
    
    // Power management
    void enterSleepMode();
    void enterDeepSleepMode();
    void wakeFromSleep();
    
    // Error handling
    void setError(const char* error);
    const char* getLastError();
    void clearError();
    
    // Version info
    const char* getVersionString();
};

// Display Manager class - handles LCD/OLED display
class DisplayManager {
private:
    static DisplayManager* instance;
    bool isInitialized;
    
public:
    static DisplayManager* getInstance();
    
    bool initialize();
    void clear();
    void refresh();
    
    // Drawing functions
    void drawPixel(uint8_t x, uint8_t y, bool on);
    void drawLine(uint8_t x1, uint8_t y1, uint8_t x2, uint8_t y2);
    void drawRectangle(uint8_t x, uint8_t y, uint8_t width, uint8_t height, bool filled);
    void drawCircle(uint8_t cx, uint8_t cy, uint8_t radius, bool filled);
    
    // Text functions
    void drawText(const std::string& text, uint8_t x, uint8_t y, FontSize size);
    void drawChar(char c, uint8_t x, uint8_t y, FontSize size);
    
    // Utility functions
    void showMessage(const std::string& message, uint32_t duration_ms = 2000);
    uint8_t getTextWidth(const std::string& text, FontSize size);
    uint8_t getTextHeight(FontSize size);
    
    // Display constants
    static const FontSize SMALL;
    static const FontSize MEDIUM;
    static const FontSize LARGE;
};

// GPS Manager class - handles GPS module
class GPSManager {
private:
    static GPSManager* instance;
    GPSData currentData;
    GPSData previousData;
    bool isRunning;
    
public:
    static GPSManager* getInstance();
    
    bool start();
    void stop();
    bool isStarted();
    
    // Data access
    GPSData getCurrentData();
    bool hasNewData();
    void resetNewDataFlag();
    
    // GPS control
    void requestFix();
    bool hasFix();
    uint32_t getTimeToFix();
    
    // Configuration
    void setUpdateRate(uint16_t rate_ms);
    void setPowerSaveMode(bool enabled);
    
private:
    void updateData();
    float calculateDistance(float lat1, float lon1, float lat2, float lon2);
};

// Heart Rate Monitor class - handles heart rate sensor
class HeartRateMonitor {
private:
    static HeartRateMonitor* instance;
    HeartRateData currentData;
    bool isRunning;
    uint16_t restingHeartRate;
    
public:
    static HeartRateMonitor* getInstance();
    
    bool start();
    void stop();
    bool isStarted();
    
    // Data access
    uint16_t getCurrentHeartRate();
    HeartRateData getCurrentData();
    bool hasNewData();
    void resetNewDataFlag();
    
    // Heart rate zones
    enum class HeartRateZone {
        REST,
        WARM_UP,
        FAT_BURN,
        CARDIO,
        PEAK,
        MAXIMUM
    };
    
    HeartRateZone getCurrentZone(uint16_t maxHR = 220);
    uint16_t getRestingHeartRate();
    void setRestingHeartRate(uint16_t bpm);
    
    // Configuration
    void setSampleRate(uint16_t rate_ms);
    void setSensorType(const char* type);
    
private:
    void updateData();
    HeartRateZone calculateZone(uint16_t bpm, uint16_t maxHR);
};

// BLE Service class - handles Bluetooth Low Energy communication
class BLEService {
private:
    static BLEService* instance;
    bool isConnected;
    bool isDiscoverable;
    
public:
    static BLEService* getInstance();
    
    bool start();
    void stop();
    void processEvents();
    
    // Connection management
    bool connect(const char* deviceAddress);
    void disconnect();
    bool isConnected();
    void setDiscoverable(bool discoverable);
    
    // File transfer
    bool hasFileRequest();
    void sendFile(const std::string& filename);
    void sendFileData(const uint8_t* data, size_t length);
    
    // Device info
    const char* getDeviceAddress();
    const char* getDeviceName();
    void setDeviceName(const char* name);
    
    // Services
    void setupRunningWatchService();
    void setupFileTransferService();
    void setupDeviceInfoService();
    
private:
    void handleFileTransferRequest();
    void handleConnectionRequest();
};

#endif // UNAWATCH_SYSTEM_H
