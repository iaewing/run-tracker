#ifndef FIT_GENERATOR_H
#define FIT_GENERATOR_H

#include <cstdint>
#include <vector>
#include <string>
#include "unawatch_system.h"

// FIT file constants
#define FIT_FILE_HEADER_SIZE 14
#define FIT_FILE_CRC_SIZE 2
#define MAX_FILE_SIZE 65536  // 64KB max for embedded systems

// FIT message types
enum class FITMessageType {
    FILE_ID = 0,
    SESSION = 18,
    LAP = 19,
    RECORD = 20,
    ACTIVITY = 34,
    DEVICE_INFO = 23
};

// FIT sport types
enum class FITSport {
    RUNNING = 1,
    CYCLING = 2,
    SWIMMING = 5,
    GENERAL = 254
};

// FIT workout types
#define FIT_WORKOUT_TYPE_RUNNING 1
#define FIT_WORKOUT_TYPE_CYCLING 2
#define FIT_WORKOUT_TYPE_SWIMMING 5

// FIT file structure
struct FITFileHeader {
    uint8_t headerSize;
    uint8_t protocolVersion;
    uint16_t profileVersion;
    uint32_t dataSize;
    uint16_t dataType;
    uint16_t crc;
};

// FIT record data
struct FITRecord {
    uint32_t timestamp;      // seconds since epoch
    float latitude;          // semicircles
    float longitude;         // semicircles
    float altitude;          // meters
    float speed;            // m/s
    uint16_t heartRate;      // bpm
    uint8_t distance;        // 100m units (scaled)
    uint8_t cadence;         // steps/minute
    uint16_t temperature;     // C * 100
};

// FIT session data
struct FITSession {
    uint32_t startTime;
    uint32_t totalTime;      // seconds
    float totalDistance;     // meters
    uint16_t maxSpeed;       // m/s * 100
    uint16_t avgHeartRate;
    uint16_t maxHeartRate;
    uint16_t avgCadence;
    uint16_t maxCadence;
    uint16_t calories;       // kcal
    float totalAscent;       // meters
    float totalDescent;      // meters
    uint8_t sport;
    uint8_t subSport;
};

// FIT Generator class
class FITGenerator {
private:
    std::vector<uint8_t> fileData;
    FITSession currentSession;
    std::vector<FITRecord> records;
    bool isWorkoutActive;
    bool isWorkoutPaused;
    uint32_t workoutStartTime;
    uint32_t lastRecordTime;
    float accumulatedDistance;
    uint16_t recordCount;
    uint32_t fileCounter;
    
    // Internal methods
    void writeHeader();
    void writeFileId();
    void writeDeviceInfo();
    void writeSession();
    void writeLap(uint32_t startTime, uint32_t endTime);
    void writeRecord(const FITRecord& record);
    void writeCRC();
    
    // FIT encoding helpers
    void writeUInt8(uint8_t value);
    void writeUInt16(uint16_t value);
    void writeUInt32(uint32_t value);
    void writeFloat(float value);
    void writeString(const std::string& str);
    void writeDefinitionMessage(FITMessageType type);
    void writeDataMessage(FITMessageType type, const void* data);
    
    // Utility methods
    float degreesToSemicircles(float degrees);
    float speedToFixedPoint(float speed);
    uint16_t temperatureToFixedPoint(float temp);
    uint32_t getCurrentTimestamp();
    std::string generateFilename();
    
public:
    FITGenerator();
    ~FITGenerator();
    
    // Workout control
    bool startWorkout(uint8_t sport = FIT_WORKOUT_TYPE_RUNNING);
    void pauseWorkout();
    void resumeWorkout();
    void endWorkout();
    
    // Data recording
    void addRecord(const GPSData& gpsData, uint16_t heartRate, uint32_t workoutDuration);
    void addLap();
    
    // File management
    bool saveFile();
    std::string getCurrentFilename();
    std::vector<std::string> getCompletedFiles();
    void deleteFile(const std::string& filename);
    void clearAllFiles();
    
    // Status
    bool isWorkoutInProgress();
    bool isWorkoutPaused();
    uint32_t getWorkoutDuration();
    float getTotalDistance();
    uint16_t getRecordCount();
    
    // Configuration
    void setDeviceSerial(uint32_t serial);
    void setDeviceVersion(uint16_t version);
    void setManufacturer(uint16_t manufacturer);
    void setProduct(uint16_t product);
    
    // Memory management
    size_t getFileSize();
    size_t getMaxFileSize();
    bool isNearCapacity();
    void optimizeMemory();
};

// Inlined helper functions
inline float FITGenerator::degreesToSemicircles(float degrees) {
    return degrees * (11930464.71111111f); // 2^31 / 180
}

inline uint16_t FITGenerator::speedToFixedPoint(float speed) {
    return static_cast<uint16_t>(speed * 1000.0f); // m/s to mm/s
}

inline uint16_t FITGenerator::temperatureToFixedPoint(float temp) {
    return static_cast<uint16_t>(temp * 100.0f);
}

#endif // FIT_GENERATOR_H
