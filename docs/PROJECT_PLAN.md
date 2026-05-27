# Project Plan: Unified Run Tracker & AI Coach

## Project Overview

A high-performance, local-first fitness ecosystem designed for runners. The system integrates a custom C++ embedded watch application, a React Native mobile app with HealthKit synchronization, and a Laravel Cloud backend for AI-driven coaching and workout analysis.

## Core Tech Stack

- **Mobile:** React Native (Expo), Expo-SQLite, PowerSync
- **Embedded:** UnaWatch SDK (C++ ARM Cortex-M binaries)
- **Backend:** Laravel Cloud (Serverless PHP 8.3+, AI Adapter Pattern)
- **Data Standards:** Garmin FIT SDK, Apple HealthKit
- **Database:** PostgreSQL (Backend), SQLite (Local-first Mobile)

---

## Phase 1: Core Foundation & Health Integration (CURRENT PHASE)
*Goal: Establish the data bridge and local-first synchronization.*

### Mobile: HealthKit Provider
- [ ] Implement `react-native-health` or `expo-health-kit`
- [ ] Create a background sync service to pull heart rate, steps, and active energy
- [ ] Complete HealthKit write integration for workout data
- [ ] Test with real device data

### Data Layer: PowerSync Setup
- [ ] Configure PowerSync service to sync local SQLite with Laravel Cloud PostgreSQL
- [ ] Define schema for `workouts`, `athlete_stats`, and `training_plans`
- [ ] Implement offline-first data operations
- [ ] Set up conflict resolution strategies

### Backend: Laravel Cloud API
- [ ] Deploy base Laravel skeleton to Laravel Cloud
- [x] Implement RESTful API endpoints for mobile app
- [x] Set up authentication with Laravel Sanctum
- [ ] Implement FIT SDK Parser to handle `.fit` file uploads
- [x] Create database migrations and models (Workout, Athlete, Device, HealthMetric, SyncState, etc.)
- [x] Configure PowerSync authentication endpoints
- [x] Set up API rate limiting
- [ ] Set up API caching
- [x] Implement comprehensive API documentation
- [x] Add API versioning strategy
- [ ] Set up monitoring and logging for API endpoints

#### Key API Endpoints for Mobile App:
- **Authentication**: `/api/auth/*` (login, register, token refresh)
- **Workouts**: `/api/workouts/*` (CRUD, analysis, export)
- **Athletes**: `/api/athletes/*` (profile, stats, trends)
- **Files**: `/api/files/*` (FIT file upload/download/processing)
- **HealthKit**: `/api/healthkit/*` (sync, webhook handling)
- **Coaching**: `/api/coaching/*` (AI insights, recommendations)
- **Devices**: `/api/devices/*` (watch registration, sync)
- **PowerSync**: `/api/powersync/*` (authentication, webhooks)

### Embedded: UnaWatch Hello World
- [ ] Set up C++ SDK and simulator
- [ ] Build "GUI Process" for basic timer and "Service Process" for heart rate polling
- [ ] Implement actual hardware abstraction layer
- [ ] Test on development hardware

---

## Phase 2: Workout Delivery & FIT Export
*Goal: Moving data from the watch to the cloud and HealthKit.*

### UnaWatch: FIT Generation
- [ ] Implement `FitHelper` to record live GPS/Sensor data into a `.fit` binary
- [ ] Add lap detection and auto-pause functionality
- [ ] Implement data compression and optimization
- [ ] Add battery-aware recording modes

### Mobile: BLE Sync
- [ ] Create the Bluetooth transfer layer to pull files from UnaWatch to the Phone
- [ ] Implement background sync with retry logic
- [ ] Add progress indicators and error handling
- [ ] Support multiple device connections

### HealthKit: Write Access
- [ ] Map FIT data to HealthKit workout types (Running) to close rings
- [ ] Handle workout metadata and custom data
- [ ] Implement proper error handling for permission issues
- [ ] Add user preference controls

### Backend: Workout Storage
- [ ] Finalize API endpoints for multi-part FIT uploads via Laravel Cloud
- [ ] Implement FIT file validation and processing pipeline
- [ ] Add data enrichment and analysis jobs
- [ ] Set up file storage and CDN distribution

---

## Phase 3: AI Coaching & Adapter Pattern
*Goal: Intelligence layer for training analysis.*

### Backend: AI Adapter Contract
- [ ] Create a PHP Interface for LLM providers (OpenAI/Anthropic/Local)
- [ ] Implement a "Run Analyzer" that consumes FIT data + HealthKit trends
- [ ] Add caching and rate limiting for AI calls
- [ ] Implement fallback analysis when AI is unavailable

### Mobile: Coaching UI
- [ ] Build a chat-based or dashboard-based interface for AI feedback
- [ ] Add real-time coaching during workouts
- [ ] Implement insight visualization and trend analysis
- [ ] Add user feedback mechanisms for AI responses

### Automation: Training Plan Generator
- [ ] Logic to adjust upcoming workouts based on previous performance and recovery data
- [ ] Implement goal setting and progress tracking
- [ ] Add adaptive training algorithms
- [ ] Create workout recommendation engine

---

## Tracking & Progress Rules for Agents

1. **Source of Truth:** The Laravel Cloud PostgreSQL database via PowerSync
2. **Data Priority:** UnaWatch (Primary for Runs) > HealthKit (Primary for Daily Activity/Health Metrics)
3. **Architecture Constraint:** All logic must support offline-first operation on the mobile client

## Current Status

### ✅ Completed Components
- Project structure and configuration
- Basic mobile app foundation with React Native/Expo
- Backend API structure with Laravel Cloud (skeleton)
- Backend Sanctum authentication and Phase 1 REST route surface
- Backend HealthKit sample/workout ingestion tables and sync-state tracking
- Backend API v1 route aliases, request throttling, and machine-readable API docs
- Embedded C++ application framework (skeleton)
- Documentation and development guides
- CI/CD pipeline setup

### 🚧 In Progress
- HealthKit provider integration in the mobile app
- PowerSync service configuration and conflict-resolution rules
- FIT upload parsing and processing pipeline
- Backend API caching, monitoring, and logging

### 📋 Next Steps
1. Implement mobile HealthKit read/write integration against the backend sync endpoints
2. Configure real PowerSync service credentials, buckets, and conflict rules
3. Add FIT upload validation and parser integration
4. Add backend API caching, monitoring, and logging

## Technical Architecture

### Data Flow
```
UnaWatch (C++) → BLE → Mobile App (React Native) → PowerSync → Backend API (Laravel) → AI Services
     ↓                                    ↓                                    ↓
FIT Files → Local SQLite → HealthKit → PostgreSQL → Analysis → Coaching Insights
```

### Mobile-Backend Integration
The mobile app communicates with the Laravel backend through a comprehensive REST API:

- **Authentication Flow**: Mobile app authenticates via `/api/auth/*` endpoints, receives JWT tokens for API access
- **Data Synchronization**: PowerSync provides bidirectional sync between local SQLite and PostgreSQL via API
- **File Operations**: FIT files uploaded to `/api/files/upload`, processed by backend, results returned to mobile
- **AI Coaching**: Mobile app requests insights from `/api/coaching/*` endpoints, displays results in UI
- **Real-time Updates**: WebSocket connections for live coaching during workouts
- **Offline Support**: All API calls cached locally, synced when connection restored

### Key Design Decisions

1. **Local-First Architecture**: Mobile app stores data locally and syncs when online
2. **PowerSync Integration**: Handles offline/online synchronization automatically
3. **AI Adapter Pattern**: Allows switching between AI providers seamlessly
4. **FIT Standard**: Ensures compatibility with existing fitness ecosystems
5. **Modular Embedded Design**: Allows easy hardware upgrades and maintenance

## Risk Assessment

### Technical Risks
- **BLE Reliability**: Connection stability between watch and phone
- **PowerSync Complexity**: Conflict resolution in distributed data
- **AI Cost Management**: Controlling API usage and costs
- **Hardware Availability**: Access to UnaWatch development kits

### Mitigation Strategies
- Implement robust retry mechanisms for BLE
- Use comprehensive testing for PowerSync scenarios
- Set up monitoring and alerts for AI usage
- Create hardware simulators for development

## Success Metrics

### Technical Metrics
- API response time < 200ms
- Mobile app startup time < 3 seconds
- Watch battery life > 24 hours
- Sync success rate > 99%

### User Metrics
- Daily active users
- Workout completion rate
- AI coaching satisfaction
- Cross-device sync reliability

## Timeline

### Phase 1 (Current): 4-6 weeks
- HealthKit integration: 1-2 weeks
- PowerSync implementation: 2-3 weeks
- Backend setup: 1-2 weeks
- Watch firmware basics: 2-3 weeks

### Phase 2: 6-8 weeks
- FIT generation: 2-3 weeks
- BLE sync: 2-3 weeks
- HealthKit write: 1-2 weeks
- Backend processing: 1-2 weeks

### Phase 3: 8-10 weeks
- AI integration: 3-4 weeks
- Coaching UI: 2-3 weeks
- Training automation: 2-3 weeks
- Testing and optimization: 1-2 weeks

## Resource Requirements

### Development Team
- Mobile Developer (React Native)
- Embedded Developer (C++)
- Backend Developer (Laravel/PHP)
- AI/ML Engineer
- QA Engineer
- DevOps Engineer

### Tools and Services
- Laravel Cloud hosting
- Expo development platform
- ARM development tools
- AI API subscriptions (OpenAI/Anthropic)
- Testing devices and simulators

## Next Actions

1. **Immediate (This Week)**
   - Complete HealthKit write functionality
   - Test PowerSync offline scenarios
   - Set up development database
   - Begin hardware testing

2. **Short Term (2-4 Weeks)**
   - Implement BLE file transfer
   - Complete FIT file processing
   - Set up CI/CD for all components
   - Start user testing

3. **Medium Term (1-2 Months)**
   - Deploy Phase 2 features
   - Begin AI integration work
   - Scale testing infrastructure
   - Prepare for beta launch

---

*This plan is a living document and will be updated as development progresses and requirements evolve.*
