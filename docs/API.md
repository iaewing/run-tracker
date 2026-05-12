# API Documentation

## Overview

The Unified Run Tracker API provides endpoints for workout data management, AI coaching, device synchronization, and health data integration.

## Base URL

- **Development**: `http://localhost:8000/api`
- **Production**: `https://your-laravel-cloud.app/api`

## Authentication

All protected endpoints require a Bearer token:

```
Authorization: Bearer {token}
```

### Get Token

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

**Response**:
```json
{
  "token": "1|abc123...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com"
  }
}
```

## Endpoints

### Authentication

#### Register User
```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "user@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

#### Refresh Token
```http
POST /api/auth/refresh
Authorization: Bearer {token}
```

#### Logout
```http
POST /api/auth/logout
Authorization: Bearer {token}
```

#### Get Current User
```http
GET /api/auth/user
Authorization: Bearer {token}
```

### Workouts

#### List Workouts
```http
GET /api/workouts
Authorization: Bearer {token}
```

**Query Parameters**:
- `page` (int) - Page number
- `per_page` (int) - Items per page (max 100)
- `sport_type` (string) - Filter by sport type
- `start_date` (date) - Filter by start date
- `end_date` (date) - Filter by end date

**Response**:
```json
{
  "data": [
    {
      "id": 1,
      "title": "Morning Run",
      "sport_type": "running",
      "start_time": "2024-01-15T07:30:00Z",
      "end_time": "2024-01-15T08:15:00Z",
      "duration_seconds": 2700,
      "distance_meters": 5000,
      "avg_heart_rate": 145,
      "max_heart_rate": 165,
      "calories_burned": 320,
      "duration_formatted": "45:00",
      "distance_formatted": "3.11 mi",
      "pace_formatted": "14:27"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 42
  }
}
```

#### Create Workout
```http
POST /api/workouts
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Evening Run",
  "sport_type": "running",
  "start_time": "2024-01-15T18:00:00Z",
  "end_time": "2024-01-15T18:45:00Z",
  "distance_meters": 5000,
  "notes": "Felt good today"
}
```

#### Get Workout Details
```http
GET /api/workouts/{id}
Authorization: Bearer {token}
```

#### Update Workout
```http
PUT /api/workouts/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Updated Run Title",
  "notes": "Updated notes"
}
```

#### Delete Workout
```http
DELETE /api/workouts/{id}
Authorization: Bearer {token}
```

#### Get Workout Laps
```http
GET /api/workouts/{id}/laps
Authorization: Bearer {token}
```

#### Export Workout
```http
GET /api/workouts/{id}/export?format=fit
Authorization: Bearer {token}
```

**Query Parameters**:
- `format` (string) - Export format: `fit`, `gpx`, `tcx`, `json`

#### Analyze Workout
```http
POST /api/workouts/{id}/analyze
Authorization: Bearer {token}
```

**Response**:
```json
{
  "analysis": {
    "overall_score": 85,
    "vo2_max_estimate": 45.2,
    "training_stress_score": 67,
    "recovery_time_hours": 24,
    "heart_rate_zones": {
      "zone1": {"min": 0.5, "max": 0.6, "time": 900},
      "zone2": {"min": 0.6, "max": 0.7, "time": 1200},
      "zone3": {"min": 0.7, "max": 0.8, "time": 600}
    }
  },
  "insights": [
    {
      "type": "performance",
      "content": "Your pace was very consistent throughout the workout.",
      "confidence": 0.9,
      "category": "positive"
    }
  ]
}
```

### Files (FIT File Management)

#### Upload FIT File
```http
POST /api/files/upload
Authorization: Bearer {token}
Content-Type: multipart/form-data

file: [FIT file]
device_id: 1
```

#### List Files
```http
GET /api/files
Authorization: Bearer {token}
```

#### Get File Details
```http
GET /api/files/{id}
Authorization: Bearer {token}
```

#### Download File
```http
GET /api/files/{id}/download
Authorization: Bearer {token}
```

#### Process File
```http
POST /api/files/{id}/process
Authorization: Bearer {token}
```

### HealthKit Integration

#### Sync HealthKit Data
```http
POST /api/healthkit/sync
Authorization: Bearer {token}
Content-Type: application/json

{
  "workouts": [
    {
      "uuid": "12345678-1234-1234-1234-123456789abc",
      "type": "running",
      "start_date": "2024-01-15T07:30:00Z",
      "end_date": "2024-01-15T08:15:00Z",
      "distance": 5000,
      "energy_burned": 320
    }
  ]
}
```

#### Get HealthKit Data
```http
GET /api/healthkit/data
Authorization: Bearer {token}
```

**Query Parameters**:
- `start_date` (date) - Start date filter
- `end_date` (date) - End date filter
- `type` (string) - Data type filter

### AI Coaching

#### Get Insights
```http
GET /api/coaching/insights
Authorization: Bearer {token}
```

#### Analyze Performance
```http
POST /api/coaching/analyze
Authorization: Bearer {token}
Content-Type: application/json

{
  "workout_ids": [1, 2, 3],
  "analysis_type": "performance_trend"
}
```

#### Get Recommendations
```http
GET /api/coaching/recommendations
Authorization: Bearer {token}
```

**Response**:
```json
{
  "recommendations": [
    {
      "type": "training",
      "title": "Add Interval Training",
      "description": "Include one interval session per week to improve speed",
      "priority": "medium"
    }
  ],
  "next_workout": {
    "type": "easy_run",
    "duration": "30-40 minutes",
    "intensity": "conversational pace",
    "purpose": "active recovery"
  }
}
```

#### Generate Training Plan
```http
POST /api/coaching/training-plan/generate
Authorization: Bearer {token}
Content-Type: application/json

{
  "goals": [
    {
      "type": "5k_race",
      "target_time": "25:00",
      "date": "2024-03-15"
    }
  ],
  "current_fitness": {
    "recent_5k_time": "28:00",
    "weekly_mileage": 15
  }
}
```

### Device Management

#### List Devices
```http
GET /api/devices
Authorization: Bearer {token}
```

#### Register Device
```http
POST /api/devices
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "UnaWatch v1",
  "type": "watch",
  "serial_number": "UW123456789",
  "firmware_version": "1.0.0"
}
```

#### Sync Device
```http
POST /api/devices/{id}/sync
Authorization: Bearer {token}
```

#### Get Device Status
```http
GET /api/devices/{id}/status
Authorization: Bearer {token}
```

### PowerSync Authentication

#### Get PowerSync Token
```http
GET /api/powersync/token
Authorization: Bearer {token}
```

**Response**:
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "endpoint": "https://your-laravel-cloud.app/powersync",
  "expires_at": "2024-01-15T18:00:00Z"
}
```

## Error Responses

All endpoints return consistent error responses:

```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "The given data was invalid.",
    "details": {
      "email": ["The email field is required."]
    }
  }
}
```

### Common Error Codes

- `UNAUTHORIZED` (401) - Invalid or missing authentication
- `FORBIDDEN` (403) - Insufficient permissions
- `NOT_FOUND` (404) - Resource not found
- `VALIDATION_ERROR` (422) - Input validation failed
- `RATE_LIMITED` (429) - Too many requests
- `SERVER_ERROR` (500) - Internal server error

## Rate Limiting

API endpoints are rate-limited to prevent abuse:

- **Default**: 60 requests per minute per user
- **File uploads**: 10 requests per minute per user
- **AI coaching**: 20 requests per minute per user

Rate limit headers are included in responses:

```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1642248000
```

## Webhooks

### HealthKit Webhook

```http
POST /api/webhooks/healthkit
Content-Type: application/json
X-HealthKit-Signature: {signature}

{
  "event": "workout.completed",
  "data": {
    "workout_uuid": "12345678-1234-1234-1234-123456789abc",
    "user_id": "user123"
  }
}
```

Webhook signatures are generated using HMAC-SHA256 with your webhook secret.

## SDKs and Libraries

### JavaScript/TypeScript
```bash
npm install @run-tracker/sdk
```

### Swift (iOS)
```swift
import RunTrackerSDK
```

### Kotlin (Android)
```kotlin
import com.runtracker.sdk
```

## Testing

Use the sandbox environment for testing:

- **Base URL**: `https://sandbox-api.run-tracker.com/api`
- **Test cards**: Available for payment testing
- **Mock data**: Pre-populated test accounts

## Support

- **Documentation**: https://docs.run-tracker.com
- **API Status**: https://status.run-tracker.com
- **Support**: api-support@run-tracker.com
