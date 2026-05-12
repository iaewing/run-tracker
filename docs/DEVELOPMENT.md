# Development Guide

## Overview

This document provides comprehensive development setup and workflow instructions for the Unified Run Tracker & AI Coach project.

## Architecture

The project consists of three main components:

1. **Mobile App** (React Native/Expo) - Cross-platform mobile application
2. **Watch App** (C++ Embedded) - Custom running watch firmware
3. **Backend** (Laravel Cloud) - Serverless API and AI coaching service

## Quick Start

### Prerequisites

- Node.js 18+ and npm
- Expo CLI (`npm install -g @expo/cli`)
- Laravel Cloud CLI
- ARM GCC toolchain for embedded development
- PostgreSQL client
- Redis (for local development)

### Initial Setup

```bash
# Clone the repository
git clone <repository-url>
cd running-app

# Install all dependencies
npm run install:all

# Setup environment files
cp mobile/.env.example mobile/.env
cp backend/.env.example backend/.env

# Generate Laravel keys
cd backend && php artisan key:generate

# Setup database
createdb run_tracker
php artisan migrate
php artisan db:seed
```

## Development Workflows

### Mobile Development

```bash
# Start Expo development server
cd mobile && npm start

# Run on iOS simulator
npm run ios

# Run on Android emulator
npm run android

# Build for production
npm run build:android
npm run build:ios
```

### Backend Development

```bash
# Start local development server
cd backend && php artisan serve

# Run tests
php artisan test

# Queue worker for background jobs
php artisan queue:work

# Database migrations
php artisan migrate
php artisan migrate:fresh --seed
```

### Watch Development

```bash
# Build the embedded application
cd watch && make

# Run in simulator
make run-simulator

# Flash to device (requires hardware)
make flash

# Debug with GDB
make debug
```

## Component Details

### Mobile App Architecture

The mobile app follows a provider-based architecture:

- **PowerSyncProvider** - Offline-first data synchronization
- **HealthKitProvider** - Apple Health integration
- **BLEProvider** - Bluetooth communication with watch

#### Key Features

- Local SQLite database with PowerSync sync
- Real-time workout tracking
- HealthKit read/write integration
- BLE file transfer from watch
- AI coaching interface

#### Development Notes

- All data operations should support offline mode
- Use PowerSync for database operations
- Follow React Native best practices
- Test on both iOS and Android platforms

### Watch Firmware Architecture

The watch app uses a modular C++ design:

- **SystemManager** - Core system functionality
- **GPSManager** - GPS data handling
- **HeartRateMonitor** - Heart rate sensor
- **FITGenerator** - Garmin FIT file creation
- **DisplayManager** - Screen rendering
- **BLEService** - Bluetooth communication

#### Key Features

- Real-time GPS and heart rate tracking
- FIT file generation for compatibility
- BLE file transfer to mobile app
- Low-power operation
- Simple button-based UI

#### Development Notes

- Follow embedded C best practices
- Minimize memory usage
- Implement proper power management
- Test with actual hardware when possible

### Backend Architecture

The Laravel Cloud backend uses a service-oriented architecture:

- **Controllers** - HTTP request handling
- **Services** - Business logic layer
- **Models** - Database relationships
- **Jobs** - Background processing
- **AI Providers** - Coach service abstraction

#### Key Features

- RESTful API with Laravel Cloud
- FIT file processing and parsing
- AI coaching with multiple providers
- PowerSync authentication
- Background job processing

#### Development Notes

- Use Laravel Cloud deployment patterns
- Implement proper error handling
- Follow PSR standards
- Write comprehensive tests

## Data Flow

### Workout Recording Flow

1. **Watch**: Records GPS/HR data → Generates FIT file
2. **Mobile**: Connects via BLE → Downloads FIT files
3. **Mobile**: Parses FIT → Saves to local SQLite
4. **PowerSync**: Syncs SQLite → PostgreSQL backend
5. **Backend**: Processes data → Generates AI insights
6. **Mobile**: Receives insights → Displays to user

### HealthKit Integration

1. **Mobile**: Requests HealthKit authorization
2. **Mobile**: Reads workout data from HealthKit
3. **Mobile**: Writes new workouts to HealthKit
4. **Backend**: Receives HealthKit webhook data
5. **Backend**: Merges with watch data

## Testing

### Mobile Testing

```bash
# Run unit tests
cd mobile && npm test

# Run integration tests
npm run test:integration

# E2E testing with Detox
npm run test:e2e
```

### Backend Testing

```bash
# Run all tests
cd backend && php artisan test

# Run specific test file
php artisan test tests/Feature/WorkoutTest.php

# Generate test coverage
php artisan test --coverage
```

### Watch Testing

```bash
# Run unit tests (if available)
make test

# Integration testing with simulator
make test:simulator
```

## Deployment

### Mobile Deployment

1. **Expo Build Service**:
   ```bash
   expo build:android
   expo build:ios
   ```

2. **App Store/Play Store**:
   - Follow platform-specific guidelines
   - Include proper app metadata
   - Test on physical devices

### Backend Deployment

1. **Laravel Cloud**:
   ```bash
   # Deploy to Laravel Cloud
   ./vendor/bin/envoy run deploy
   
   # Zero-downtime deployment
   ./vendor/bin/envoy run deploy:zero-downtime
   ```

2. **Environment Configuration**:
   - Set production environment variables
   - Configure database connections
   - Setup monitoring and logging

### Watch Firmware Deployment

1. **OTA Updates**:
   - Implement secure update mechanism
   - Version management
   - Rollback capability

2. **Factory Flashing**:
   - Production programming
   - Quality assurance testing
   - Certification

## Monitoring and Debugging

### Mobile Debugging

- Use Expo DevTools
- React Native Debugger
- Flipper for advanced debugging
- Crashlytics for production monitoring

### Backend Monitoring

- Laravel Telescope for local debugging
- Laravel Cloud metrics
- Error tracking with Sentry
- Performance monitoring

### Watch Debugging

- Serial console output
- Logic analyzer for hardware issues
- Power consumption profiling
- Memory usage analysis

## Security Considerations

### Mobile Security

- Secure API token storage
- Certificate pinning for API calls
- Biometric authentication
- Data encryption at rest

### Backend Security

- API rate limiting
- Input validation and sanitization
- SQL injection prevention
- Secure file upload handling

### Watch Security

- Secure BLE pairing
- Encrypted data transmission
- Secure firmware updates
- Protection against physical access

## Performance Optimization

### Mobile Performance

- Optimize bundle size
- Use lazy loading for components
- Implement proper caching strategies
- Monitor memory usage

### Backend Performance

- Database query optimization
- Implement caching layers
- Use queue systems for heavy tasks
- Monitor response times

### Watch Performance

- Minimize power consumption
- Optimize memory usage
- Efficient data structures
- Proper sleep modes

## Contributing

1. Follow the established code style
2. Write comprehensive tests
3. Update documentation
4. Create pull requests for review
5. Follow git commit message conventions

## Troubleshooting

### Common Issues

**Mobile build failures**:
- Check Node.js version compatibility
- Clear npm cache: `npm cache clean --force`
- Reinstall dependencies: `rm -rf node_modules && npm install`

**Backend deployment issues**:
- Verify environment variables
- Check database connections
- Review Laravel Cloud logs

**Watch compilation errors**:
- Verify ARM toolchain installation
- Check linker script paths
- Review memory map for overflow issues

### Getting Help

- Check the issue tracker on GitHub
- Review documentation
- Join the development Discord/Slack
- Contact the maintainers directly
