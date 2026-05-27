# API Documentation

## Overview

The Unified Run Tracker API currently supports Phase 1 backend testing for authentication, workouts, athlete profile data, device registration, HealthKit ingestion, and sync-state reporting.

## Base URLs

- Development: `http://localhost:8000/api/v1`
- Legacy compatibility: `http://localhost:8000/api`

Prefer `/api/v1` for new clients.

## Authentication

Protected endpoints require a Laravel Sanctum bearer token:

```http
Authorization: Bearer {token}
```

### Register

```http
POST /api/v1/auth/register
Content-Type: application/json

{
  "name": "Test Runner",
  "email": "runner@example.com",
  "password": "password-secret",
  "password_confirmation": "password-secret"
}
```

### Login

```http
POST /api/v1/auth/login
Content-Type: application/json

{
  "email": "runner@example.com",
  "password": "password-secret"
}
```

### Authenticated User

```http
GET /api/v1/auth/user
Authorization: Bearer {token}
```

### Refresh Token

```http
POST /api/v1/auth/refresh
Authorization: Bearer {token}
```

### Logout

```http
POST /api/v1/auth/logout
Authorization: Bearer {token}
```

## Rate Limiting

API routes use the `api` rate limiter. Configure it with:

```env
RATE_LIMITING_REQUESTS_PER_MINUTE=60
```

## Discovery

```http
GET /api/v1/health
GET /api/v1/docs
```

`/api/v1/docs` returns a machine-readable contract with endpoint categories, supported enum values, rate limit configuration, and example payloads.

## Workouts

```http
GET /api/v1/workouts
POST /api/v1/workouts
GET /api/v1/workouts/{workout}
PATCH /api/v1/workouts/{workout}
DELETE /api/v1/workouts/{workout}
```

Create payload:

```json
{
  "title": "Morning Run",
  "sport_type": "running",
  "start_time": "2026-05-26T10:00:00Z",
  "end_time": "2026-05-26T10:45:00Z",
  "distance_meters": 8000,
  "duration_seconds": 2700,
  "avg_heart_rate": 145,
  "max_heart_rate": 172,
  "calories_burned": 520,
  "notes": "Easy aerobic run"
}
```

Supported `sport_type` values: `running`, `cycling`, `swimming`, `walking`.

## Athletes

```http
GET /api/v1/athletes
GET /api/v1/athletes/{athlete}
PATCH /api/v1/athletes/{athlete}
GET /api/v1/athletes/{athlete}/stats
GET /api/v1/athletes/{athlete}/trends
POST /api/v1/athletes/{athlete}/goals
```

User registration creates the initial athlete profile.

## Devices

```http
GET /api/v1/devices
POST /api/v1/devices
GET /api/v1/devices/{device}
PATCH /api/v1/devices/{device}
DELETE /api/v1/devices/{device}
POST /api/v1/devices/{device}/sync
GET /api/v1/devices/{device}/status
```

Create payload:

```json
{
  "name": "UnaWatch Dev Kit",
  "type": "watch",
  "serial_number": "UW-001",
  "firmware_version": "0.1.0"
}
```

Supported `type` values: `watch`, `phone`, `tablet`.

## HealthKit

```http
POST /api/v1/healthkit/sync
GET /api/v1/healthkit/data
POST /api/v1/healthkit/webhook
DELETE /api/v1/healthkit/clear
```

Sync payload:

```json
{
  "cursor": "hk-cursor-1",
  "samples": [
    {
      "external_id": "sample-heart-rate-1",
      "type": "heart_rate",
      "value": 150,
      "unit": "count/min",
      "measured_at": "2026-05-26T10:05:00Z"
    }
  ],
  "workouts": [
    {
      "external_id": "healthkit-workout-1",
      "title": "HealthKit Morning Run",
      "sport_type": "running",
      "start_time": "2026-05-26T10:00:00Z",
      "end_time": "2026-05-26T10:45:00Z",
      "distance_meters": 8000,
      "duration_seconds": 2700,
      "avg_heart_rate": 145,
      "calories_burned": 520
    }
  ]
}
```

Supported sample `type` values: `heart_rate`, `steps`, `active_energy`, `distance`, `vo2_max`, `resting_heart_rate`.

Records with `external_id` are upserted per user and source, which lets mobile clients retry sync payloads safely.

## PowerSync

```http
GET /api/v1/powersync/token
POST /api/v1/powersync/webhook
```

Webhook payload:

```json
{
  "source": "powersync",
  "cursor": "ps-cursor-1",
  "status": "synced",
  "metadata": {
    "bucket": "user-data"
  }
}
```

Current sync tables reported by `/api/v1/powersync/token`: `workouts`, `health_metrics`, `athletes`, `devices`.

## Files And Coaching

The files and coaching endpoints are exposed for the Phase 1 route contract, but FIT parsing and AI analysis are still pending implementation.

```http
POST /api/v1/files/upload
GET /api/v1/files
GET /api/v1/files/{file}
DELETE /api/v1/files/{file}
GET /api/v1/files/{file}/download
POST /api/v1/files/{file}/process

GET /api/v1/coaching/insights
POST /api/v1/coaching/analyze
GET /api/v1/coaching/recommendations
POST /api/v1/coaching/feedback
GET /api/v1/coaching/training-plan
POST /api/v1/coaching/training-plan/generate
```
