# API Design — Pollution Control Center (PCC)

**Version:** 1.0.0  
**Date:** June 2026  
**Base URL:** `https://api.pcc.gov/v1`  
**Auth:** Laravel Sanctum (Bearer Token)  
**Format:** JSON (application/json)

---

## Table of Contents

1. [API Conventions](#1-api-conventions)
2. [Authentication](#2-authentication)
3. [Response Structure](#3-response-structure)
4. [Error Codes](#4-error-codes)
5. [Endpoints](#5-endpoints)
   - 5.1 [Auth](#51-auth)
   - 5.2 [Dashboard](#52-dashboard)
   - 5.3 [Zones](#53-zones)
   - 5.4 [Monitoring Stations](#54-monitoring-stations)
   - 5.5 [Pollutant Types](#55-pollutant-types)
   - 5.6 [Pollution Records](#56-pollution-records)
   - 5.7 [Industries](#57-industries)
   - 5.8 [Inspections](#58-inspections)
   - 5.9 [Alerts](#59-alerts)
   - 5.10 [Reports](#510-reports)
   - 5.11 [Users](#511-users)
6. [Webhook Events](#6-webhook-events)
7. [Rate Limiting](#7-rate-limiting)
8. [Versioning](#8-versioning)

---

## 1. API Conventions

| Convention | Rule |
|-----------|------|
| **URL style** | Kebab-case plural nouns: `/pollution-records`, `/monitoring-stations` |
| **Methods** | `GET` list/show · `POST` create · `PUT` full update · `PATCH` partial · `DELETE` remove |
| **Pagination** | All list endpoints paginated; default `per_page=25`, max `100` |
| **Filtering** | Query params: `?zone_id=1&status=active&from=2026-01-01&to=2026-06-30` |
| **Sorting** | `?sort=recorded_at&order=desc` |
| **ID exposure** | External endpoints use `public_id` (UUID), not internal integer `id` |
| **Dates** | ISO 8601: `2026-06-21T15:30:00Z` |
| **Soft deletes** | Deleted records return `404`; not exposed via API |

---

## 2. Authentication

### Obtain Token

```http
POST /v1/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "secret"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "token": "1|abc123xyz...",
    "token_type": "Bearer",
    "expires_at": "2026-12-31T23:59:59Z",
    "user": {
      "id": "550e8400-e29b-41d4-a716-446655440000",
      "name": "Arun Kumar",
      "email": "arun@example.com",
      "roles": ["inspector"]
    }
  }
}
```

### Use Token

```http
Authorization: Bearer 1|abc123xyz...
```

---

## 3. Response Structure

### Success (Single Resource)
```json
{
  "success": true,
  "data": { ... },
  "message": "Resource created successfully."
}
```

### Success (Collection)
```json
{
  "success": true,
  "data": [ ... ],
  "meta": {
    "current_page": 1,
    "per_page": 25,
    "total": 150,
    "last_page": 6,
    "from": 1,
    "to": 25
  },
  "links": {
    "first": "https://api.pcc.gov/v1/pollution-records?page=1",
    "last": "https://api.pcc.gov/v1/pollution-records?page=6",
    "prev": null,
    "next": "https://api.pcc.gov/v1/pollution-records?page=2"
  }
}
```

### Error
```json
{
  "success": false,
  "message": "The given data was invalid.",
  "errors": {
    "value": ["The value field is required."],
    "station_id": ["The selected station does not exist."]
  }
}
```

---

## 4. Error Codes

| HTTP Status | Meaning |
|-------------|---------|
| `200` | OK |
| `201` | Created |
| `204` | No Content (DELETE success) |
| `400` | Bad Request |
| `401` | Unauthenticated |
| `403` | Forbidden (insufficient role) |
| `404` | Not Found |
| `409` | Conflict (duplicate) |
| `422` | Validation Error |
| `429` | Too Many Requests |
| `500` | Internal Server Error |

---

## 5. Endpoints

---

### 5.1 Auth

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/auth/login` | Login and receive token | No |
| POST | `/auth/logout` | Revoke current token | Yes |
| POST | `/auth/refresh` | Refresh token | Yes |
| GET | `/auth/me` | Get current user profile | Yes |
| POST | `/auth/forgot-password` | Send password reset email | No |
| POST | `/auth/reset-password` | Reset password with token | No |

---

### 5.2 Dashboard

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/dashboard/stats` | KPI summary (totals, alerts, compliance %) | All |
| GET | `/dashboard/pollution-trend` | Pollution trend data for chart | All |
| GET | `/dashboard/zone-heatmap` | Zone-level pollution intensity data | All |
| GET | `/dashboard/recent-alerts` | Latest 10 open alerts | All |
| GET | `/dashboard/station-status` | Station online/offline summary | All |

**GET `/dashboard/stats` Response:**
```json
{
  "success": true,
  "data": {
    "total_stations": 48,
    "active_stations": 42,
    "open_alerts": 7,
    "critical_alerts": 2,
    "industries_compliant": 134,
    "industries_non_compliant": 12,
    "records_today": 1582,
    "last_updated": "2026-06-21T14:00:00Z"
  }
}
```

---

### 5.3 Zones

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/zones` | List all zones | All |
| GET | `/zones/{id}` | Get zone detail | All |
| POST | `/zones` | Create zone | admin |
| PUT | `/zones/{id}` | Update zone | admin |
| DELETE | `/zones/{id}` | Soft delete zone | super-admin |

---

### 5.4 Monitoring Stations

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/monitoring-stations` | List stations (filterable) | All |
| GET | `/monitoring-stations/{id}` | Get station detail | All |
| POST | `/monitoring-stations` | Register new station | admin |
| PUT | `/monitoring-stations/{id}` | Update station | admin |
| PATCH | `/monitoring-stations/{id}/status` | Update station status | admin |
| DELETE | `/monitoring-stations/{id}` | Remove station | admin |
| GET | `/monitoring-stations/{id}/readings` | Latest readings for a station | All |

**GET `/monitoring-stations` Query Params:**
```
?zone_id=3
&type=air
&status=active
&sort=name
&order=asc
&per_page=50
```

**POST `/monitoring-stations` Request:**
```json
{
  "zone_id": "uuid-zone",
  "name": "Station Alpha - CBD",
  "code": "STA-CBD-001",
  "type": "air",
  "latitude": 13.0827,
  "longitude": 80.2707,
  "address": "Near Town Hall, Chennai",
  "installed_at": "2026-01-15"
}
```

---

### 5.5 Pollutant Types

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/pollutant-types` | List all pollutant types | All |
| GET | `/pollutant-types/{id}` | Get pollutant type | All |
| POST | `/pollutant-types` | Create pollutant type | admin |
| PUT | `/pollutant-types/{id}` | Update pollutant type | admin |

---

### 5.6 Pollution Records

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/pollution-records` | List records (filterable) | All |
| GET | `/pollution-records/{id}` | Get record detail | All |
| POST | `/pollution-records` | Submit single record | admin, inspector |
| POST | `/pollution-records/batch` | Bulk upload (IoT/sensor) | admin, api-client |
| PATCH | `/pollution-records/{id}/verify` | Verify a record | admin, analyst |
| DELETE | `/pollution-records/{id}` | Soft delete record | admin |

**GET `/pollution-records` Query Params:**
```
?station_id=uuid
&pollutant_type_id=uuid
&severity=critical
&source=sensor
&from=2026-06-01
&to=2026-06-21
&sort=recorded_at
&order=desc
```

**POST `/pollution-records` Request:**
```json
{
  "station_id": "550e8400-e29b-41d4-a716-446655440001",
  "pollutant_type_id": "550e8400-e29b-41d4-a716-446655440010",
  "value": 145.5,
  "unit": "µg/m³",
  "source": "sensor",
  "recorded_at": "2026-06-21T14:30:00Z",
  "notes": "Elevated reading near industrial zone"
}
```

**POST `/pollution-records/batch` Request:**
```json
{
  "station_id": "uuid",
  "records": [
    { "pollutant_type_id": "uuid", "value": 145.5, "recorded_at": "2026-06-21T14:00:00Z" },
    { "pollutant_type_id": "uuid", "value": 148.2, "recorded_at": "2026-06-21T14:15:00Z" }
  ]
}
```

**Response (single record):**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "station": { "id": "uuid", "name": "Station Alpha - CBD", "code": "STA-CBD-001" },
    "pollutant_type": { "id": "uuid", "name": "PM2.5", "code": "PM25", "unit": "µg/m³" },
    "value": 145.5,
    "unit": "µg/m³",
    "severity": "critical",
    "source": "sensor",
    "recorded_at": "2026-06-21T14:30:00Z",
    "verified": false,
    "created_at": "2026-06-21T14:30:05Z"
  }
}
```

---

### 5.7 Industries

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/industries` | List industries (filterable) | All |
| GET | `/industries/{id}` | Industry detail + compliance | All |
| POST | `/industries` | Register industry | admin |
| PUT | `/industries/{id}` | Update industry | admin |
| PATCH | `/industries/{id}/compliance` | Update compliance status | admin |
| DELETE | `/industries/{id}` | Soft delete | admin |
| GET | `/industries/{id}/inspections` | Inspection history | All |
| GET | `/industries/{id}/documents` | Documents list | All |
| POST | `/industries/{id}/documents` | Upload document | admin, inspector |
| DELETE | `/industries/{id}/documents/{docId}` | Remove document | admin |

**GET `/industries` Query Params:**
```
?zone_id=uuid
&category=red
&compliance_status=non_compliant
&search=chemical
```

---

### 5.8 Inspections

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/inspections` | List inspections | All (filtered by role) |
| GET | `/inspections/{id}` | Inspection detail | All |
| POST | `/inspections` | Schedule inspection | admin |
| PUT | `/inspections/{id}` | Update inspection | admin, inspector |
| PATCH | `/inspections/{id}/status` | Update status | admin, inspector |
| DELETE | `/inspections/{id}` | Cancel/delete | admin |
| GET | `/inspections/{id}/findings` | List findings | All |
| POST | `/inspections/{id}/findings` | Add finding | inspector |
| PATCH | `/inspections/{id}/findings/{findingId}` | Update finding | inspector, admin |
| POST | `/inspections/{id}/photos` | Upload photos | inspector |
| GET | `/inspections/{id}/photos` | List photos | All |

**POST `/inspections` Request:**
```json
{
  "industry_id": "uuid",
  "scheduled_date": "2026-07-01",
  "assigned_to": "user-uuid",
  "type": "routine",
  "priority": "medium"
}
```

**PATCH `/inspections/{id}/status` Request:**
```json
{
  "status": "completed",
  "conducted_date": "2026-07-01",
  "overall_rating": "satisfactory",
  "remarks": "Industry is compliant with all norms."
}
```

---

### 5.9 Alerts

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/alerts` | List alerts (filterable) | All |
| GET | `/alerts/{id}` | Alert detail | All |
| PATCH | `/alerts/{id}/acknowledge` | Acknowledge alert | admin, analyst |
| PATCH | `/alerts/{id}/resolve` | Resolve alert | admin |
| PATCH | `/alerts/{id}/false-positive` | Mark false positive | admin |
| GET | `/alert-rules` | List alert rules | admin |
| POST | `/alert-rules` | Create alert rule | admin |
| PUT | `/alert-rules/{id}` | Update rule | admin |
| DELETE | `/alert-rules/{id}` | Delete rule | admin |

**GET `/alerts` Query Params:**
```
?status=open
&severity=critical
&station_id=uuid
&from=2026-06-01
```

---

### 5.10 Reports

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/reports` | List generated reports | All |
| GET | `/reports/{id}` | Report detail + status | All |
| POST | `/reports` | Request report generation | All |
| GET | `/reports/{id}/download` | Download report file | All |
| DELETE | `/reports/{id}` | Delete report | admin |

**POST `/reports` Request:**
```json
{
  "title": "June 2026 Monthly Air Quality Report",
  "type": "monthly",
  "format": "pdf",
  "parameters": {
    "zone_id": "uuid",
    "month": "2026-06",
    "pollutant_types": ["PM25", "NO2", "SO2"]
  }
}
```

**GET `/reports/{id}` Response:**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "title": "June 2026 Monthly Air Quality Report",
    "type": "monthly",
    "format": "pdf",
    "status": "completed",
    "generated_by": { "id": "uuid", "name": "Admin User" },
    "generated_at": "2026-06-21T10:00:00Z",
    "expires_at": "2026-07-21T10:00:00Z",
    "download_url": "https://api.pcc.gov/v1/reports/uuid/download"
  }
}
```

---

### 5.11 Users

| Method | Endpoint | Description | Roles |
|--------|----------|-------------|-------|
| GET | `/users` | List users | admin |
| GET | `/users/{id}` | User detail | admin, self |
| POST | `/users` | Create user | admin |
| PUT | `/users/{id}` | Update user | admin |
| PATCH | `/users/{id}/toggle-active` | Activate/deactivate | admin |
| DELETE | `/users/{id}` | Soft delete user | super-admin |
| GET | `/users/{id}/activity` | Audit log for user | admin |
| POST | `/users/{id}/assign-role` | Assign role | admin |
| DELETE | `/users/{id}/remove-role` | Remove role | admin |

---

## 6. Webhook Events

External systems (IoT platforms, third-party tools) can subscribe to these events:

| Event | Payload Summary |
|-------|----------------|
| `pollution.threshold.breached` | Station, pollutant, value, severity |
| `inspection.completed` | Industry, inspector, rating, findings count |
| `alert.created` | Alert details |
| `report.generated` | Report ID, download URL |

**Webhook Delivery:**
```json
{
  "event": "pollution.threshold.breached",
  "occurred_at": "2026-06-21T14:30:00Z",
  "payload": {
    "alert_id": "uuid",
    "station": { "id": "uuid", "name": "Station Alpha", "code": "STA-001" },
    "pollutant": { "code": "PM25", "name": "PM2.5" },
    "value": 245.8,
    "threshold": 150.0,
    "severity": "extreme"
  }
}
```

---

## 7. Rate Limiting

| Consumer Type | Limit |
|--------------|-------|
| Authenticated users | 300 req / minute |
| IoT / Sensor API clients | 1000 req / minute |
| Unauthenticated | 60 req / minute |
| Report generation | 5 req / minute |

Headers returned on every response:
```
X-RateLimit-Limit: 300
X-RateLimit-Remaining: 297
X-RateLimit-Reset: 1750512060
```

---

## 8. Versioning

- Current version: **v1**
- Version included in URL: `/v1/...`
- When breaking changes are introduced, `/v2/...` will be created
- Previous versions supported for minimum 12 months after deprecation notice

---

*See [ARCHITECTURE.md](./ARCHITECTURE.md) for system design context and [DATABASE_DESIGN.md](./DATABASE_DESIGN.md) for data schema details.*
