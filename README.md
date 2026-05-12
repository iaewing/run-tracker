# Unified Run Tracker & AI Coach

A high-performance, local-first fitness ecosystem designed for runners. The system integrates a custom C++ embedded watch application, a React Native mobile app with HealthKit synchronization, and a Laravel Cloud backend for AI-driven coaching and workout analysis.

## Architecture Overview

```
┌─────────────────┐    BLE/HealthKit    ┌─────────────────┐    PowerSync    ┌─────────────────┐
│   UnaWatch      │ ◄─────────────────► │  Mobile App     │ ◄─────────────► │ Laravel Cloud   │
│   (C++ Embedded)│                     │ (React Native)  │                 │ (Backend)       │
│                 │                     │                 │                 │                 │
│ • GPS Tracking  │                     │ • HealthKit     │                 │ • AI Coaching   │
│ • Heart Rate    │                     │ • Local SQLite  │                 │ • FIT Parser    │
│ • FIT Export    │                     │ • BLE Sync      │                 │ • PostgreSQL    │
└─────────────────┘                     └─────────────────┘                 └─────────────────┘
```

## Core Tech Stack

- **Mobile:** React Native (Expo), Expo-SQLite, PowerSync
- **Embedded:** UnaWatch SDK (C++ ARM Cortex-M binaries)
- **Backend:** Laravel Cloud (Serverless PHP 8.3+, AI Adapter Pattern)
- **Data Standards:** Garmin FIT SDK, Apple HealthKit
- **Database:** PostgreSQL (Backend), SQLite (Local-first Mobile)

## Project Structure

```
running-app/
├── mobile/                 # React Native mobile app
├── watch/                  # C++ embedded watch application
├── backend/                # Laravel Cloud backend
├── shared/                 # Shared schemas, types, documentation
├── docs/                   # Development guides and API docs
└── scripts/                # Development and deployment scripts
```

## Development Phases

### Phase 1: Core Foundation & Health Integration (CURRENT)
- [x] Project structure setup
- [ ] Mobile: HealthKit Provider
- [ ] Data Layer: PowerSync Setup
- [ ] Backend: Laravel Cloud Initialization
- [ ] Embedded: UnaWatch Hello World

### Phase 2: Workout Delivery & FIT Export
- [ ] UnaWatch: FIT Generation
- [ ] Mobile: BLE Sync
- [ ] HealthKit: Write Access
- [ ] Backend: Workout Storage

### Phase 3: AI Coaching & Adapter Pattern
- [ ] Backend: AI Adapter Contract
- [ ] Mobile: Coaching UI
- [ ] Automation: Training Plan Generator

## Quick Start

### Prerequisites
- Node.js 18+
- Expo CLI
- Laravel Cloud CLI
- C++ ARM toolchain (for watch development)

### Setup
```bash
# Clone and setup
git clone <repository>
cd running-app

# Install dependencies for all components
npm run install:all

# Start development servers
npm run dev:mobile    # Expo development server
npm run dev:backend   # Laravel Cloud local
npm run dev:watch     # Watch simulator
```

## Data Flow & Architecture Rules

1. **Source of Truth:** Laravel Cloud PostgreSQL via PowerSync
2. **Data Priority:** UnaWatch (Primary for Runs) > HealthKit (Primary for Daily Activity)
3. **Architecture Constraint:** All logic must support offline-first operation

## Contributing

See [DEVELOPMENT.md](./docs/DEVELOPMENT.md) for detailed setup and contribution guidelines.

## License

MIT License - see [LICENSE](./LICENSE) for details.
