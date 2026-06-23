# Architecture & Design — Pollution Control Center (PCC)

**Version:** 1.0.0  
**Date:** June 2026  
**Stack:** Laravel 11 · PHP 8.3+ · JavaScript · MySQL 8 · Redis

---

## Table of Contents

1. [System Overview](#1-system-overview)
2. [High-Level Architecture](#2-high-level-architecture)
3. [Layered Architecture](#3-layered-architecture)
4. [Module Breakdown](#4-module-breakdown)
5. [Frontend Architecture](#5-frontend-architecture)
6. [Backend Architecture](#6-backend-architecture)
7. [Database Layer](#7-database-layer)
8. [Caching Strategy](#8-caching-strategy)
9. [Queue & Background Jobs](#9-queue--background-jobs)
10. [Real-time & Broadcasting](#10-real-time--broadcasting)
11. [Authentication & Authorization](#11-authentication--authorization)
12. [File Storage](#12-file-storage)
13. [External Integrations](#13-external-integrations)
14. [Security Architecture](#14-security-architecture)
15. [Deployment Architecture](#15-deployment-architecture)
16. [Directory Structure](#16-directory-structure)

---

## 1. System Overview

The **Pollution Control Center (PCC)** is a centralized web platform that enables environmental regulators to:

- Ingest pollution data from field sensors, IoT devices, and manual entries
- Track regulatory compliance for registered industries
- Manage inspection and enforcement workflows
- Issue real-time alerts when pollution thresholds are breached
- Generate analytical reports and dashboards

The system follows a **monolithic Laravel application** pattern with a clear separation of concerns using service layers, repositories, and modular design — keeping the architecture maintainable and ready for future API-first extraction if needed.

---

## 2. High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                          CLIENTS                                │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────────────┐  │
│  │  Web Browser │  │  Mobile App  │  │  IoT Sensors / API   │  │
│  │  (SPA/Blade) │  │  (Future)    │  │  (External Systems)  │  │
│  └──────┬───────┘  └──────┬───────┘  └──────────┬───────────┘  │
└─────────┼────────────────┼──────────────────────┼──────────────┘
          │                │                       │
          ▼                ▼                       ▼
┌─────────────────────────────────────────────────────────────────┐
│                       NGINX / Web Server                        │
│                   (Reverse Proxy + SSL Termination)             │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│                   LARAVEL 11 APPLICATION                        │
│                                                                 │
│  ┌───────────────┐  ┌────────────────┐  ┌──────────────────┐   │
│  │  Web Routes   │  │   API Routes   │  │  Console Routes  │   │
│  │  (Blade/Web)  │  │  (REST/JSON)   │  │  (Artisan CRON)  │   │
│  └───────┬───────┘  └────────┬───────┘  └────────┬─────────┘   │
│          └──────────────────┴──────────────────┘             │
│                              │                                  │
│                    ┌─────────▼─────────┐                       │
│                    │    Controllers    │                        │
│                    └─────────┬─────────┘                       │
│                              │                                  │
│                    ┌─────────▼─────────┐                       │
│                    │  Service Layer    │                        │
│                    └─────────┬─────────┘                       │
│                              │                                  │
│          ┌───────────────────┼───────────────────┐             │
│          │                   │                   │             │
│  ┌───────▼──────┐  ┌────────▼──────┐  ┌────────▼──────┐      │
│  │ Repositories │  │    Models     │  │     Jobs      │      │
│  │  (DB Access) │  │  (Eloquent)   │  │  (Queued)     │      │
│  └───────┬──────┘  └───────────────┘  └───────────────┘      │
└──────────┼──────────────────────────────────────────────────────┘
           │
           ▼
┌──────────────────────────────────────────────────────────────┐
│                      DATA LAYER                              │
│                                                              │
│  ┌─────────────┐  ┌──────────────┐  ┌────────────────────┐  │
│  │  MySQL 8.0  │  │    Redis     │  │  File Storage      │  │
│  │  (Primary)  │  │  (Cache/     │  │  (Local / S3)      │  │
│  │             │  │   Queues)    │  │                    │  │
│  └─────────────┘  └──────────────┘  └────────────────────┘  │
└──────────────────────────────────────────────────────────────┘
```

---

## 3. Layered Architecture

The application follows a **4-layer architecture**:

```
┌────────────────────────────────────────────────────────┐
│ PRESENTATION LAYER                                     │
│  Blade Templates · Alpine.js · Tailwind CSS            │
│  Chart.js · Leaflet.js · Axios HTTP Client             │
└────────────────────────────────────────────────────────┘
                          │
                          ▼
┌────────────────────────────────────────────────────────┐
│ APPLICATION LAYER                                      │
│  HTTP Controllers · Form Requests · API Resources     │
│  Middleware · Route Service Providers                  │
└────────────────────────────────────────────────────────┘
                          │
                          ▼
┌────────────────────────────────────────────────────────┐
│ DOMAIN / BUSINESS LOGIC LAYER                         │
│  Services · Actions · Events · Listeners              │
│  Notifications · Jobs · Policies · DTOs               │
└────────────────────────────────────────────────────────┘
                          │
                          ▼
┌────────────────────────────────────────────────────────┐
│ INFRASTRUCTURE / DATA LAYER                           │
│  Eloquent Models · Repositories · Database            │
│  Redis Cache · File Storage · External APIs           │
└────────────────────────────────────────────────────────┘
```

### Design Principles

| Principle | Application |
|-----------|-------------|
| **Single Responsibility** | Each class has one reason to change |
| **Service Layer** | Business logic lives in `app/Services/`, not in controllers |
| **Repository Pattern** | Database queries abstracted behind repository interfaces |
| **Form Requests** | Validation always in dedicated `FormRequest` classes |
| **API Resources** | All API responses shaped via `JsonResource` transformers |
| **Events & Listeners** | Side effects (alerts, emails) triggered via events |
| **Fat Model Warning** | Models contain only relationships, scopes, casts, and accessors |

---

## 4. Module Breakdown

### 4.1 Module Map

```
app/
├── Modules/
│   ├── Dashboard/
│   ├── MonitoringStation/
│   ├── PollutionRecord/
│   ├── Industry/
│   ├── Inspection/
│   ├── Alert/
│   ├── Report/
│   ├── User/
│   └── AuditLog/
```

Each module follows the same internal structure:

```
Modules/PollutionRecord/
├── Controllers/
│   ├── PollutionRecordController.php      (Web)
│   └── Api/PollutionRecordController.php  (API)
├── Services/
│   └── PollutionRecordService.php
├── Repositories/
│   ├── PollutionRecordRepository.php
│   └── PollutionRecordRepositoryInterface.php
├── Models/
│   └── PollutionRecord.php
├── Requests/
│   ├── StorePollutionRecordRequest.php
│   └── UpdatePollutionRecordRequest.php
├── Resources/
│   └── PollutionRecordResource.php
├── Events/
│   └── PollutionThresholdBreached.php
├── Listeners/
│   └── SendPollutionAlert.php
├── Jobs/
│   └── ProcessSensorDataJob.php
└── Policies/
    └── PollutionRecordPolicy.php
```

### 4.2 Module Responsibilities

| Module | Responsibility |
|--------|---------------|
| **Dashboard** | Aggregate stats, live charts, map heatmap rendering |
| **MonitoringStation** | CRUD for sensor stations, zone assignments, sensor status |
| **PollutionRecord** | Ingest, validate, store pollution readings; threshold checks |
| **Industry** | Industry registry, compliance status, document management |
| **Inspection** | Schedule inspections, assign inspectors, record outcomes |
| **Alert** | Threshold rules engine, alert dispatch, notification history |
| **Report** | PDF/Excel report generation, scheduled report delivery |
| **User** | Authentication, roles/permissions, profile management |
| **AuditLog** | System-wide activity tracking, change history |

---

## 5. Frontend Architecture

### 5.1 Stack

```
Browser
  └── Blade Templates (Server-side rendering)
       ├── Tailwind CSS    (utility-first styling)
       ├── Alpine.js       (lightweight reactive UI components)
       ├── Axios           (HTTP requests to API endpoints)
       ├── Chart.js        (line/bar/pie charts for pollution trends)
       └── Leaflet.js      (interactive maps with station markers)
```

### 5.2 Page Structure

```
resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php          (main authenticated layout)
│   │   ├── auth.blade.php         (login/register layout)
│   │   └── partials/
│   │       ├── sidebar.blade.php
│   │       ├── topbar.blade.php
│   │       └── footer.blade.php
│   └── modules/
│       ├── dashboard/
│       ├── monitoring-stations/
│       ├── pollution-records/
│       ├── industries/
│       ├── inspections/
│       ├── alerts/
│       ├── reports/
│       └── users/
├── js/
│   ├── app.js
│   ├── bootstrap.js
│   └── modules/
│       ├── dashboard/
│       │   ├── pollution-chart.js
│       │   └── station-map.js
│       ├── alerts/
│       │   └── realtime-alerts.js
│       └── reports/
│           └── report-filters.js
└── css/
    └── app.css
```

### 5.3 Real-time UI Updates

- **Laravel Reverb** (WebSocket server) broadcasts events to the frontend
- **Echo.js** (or `@laravel/echo`) listens in the browser for live data
- Dashboard charts refresh automatically when new pollution records arrive
- Alert banners appear instantly when a threshold is breached

---

## 6. Backend Architecture

### 6.1 Request Lifecycle

```
HTTP Request
     │
     ▼
Middleware Stack
  ├── Authenticate
  ├── VerifyCsrfToken
  ├── ThrottleRequests
  └── SetLocale
     │
     ▼
Controller (thin — receives, delegates, returns)
     │
     ▼
FormRequest (validates input)
     │
     ▼
Service (orchestrates business logic)
     │
     ├──▶ Repository (data access)
     │        └──▶ Eloquent Model
     │
     ├──▶ Events (fire side-effects)
     │        └──▶ Listeners (email, SMS, audit log)
     │
     └──▶ Jobs (defer heavy work to queue)
     │
     ▼
Controller returns JsonResource / Blade View
```

### 6.2 Service Pattern Example

```php
// app/Modules/PollutionRecord/Services/PollutionRecordService.php

class PollutionRecordService
{
    public function __construct(
        private readonly PollutionRecordRepositoryInterface $repository,
        private readonly ThresholdCheckerService $thresholdChecker,
    ) {}

    public function store(StorePollutionRecordDTO $dto): PollutionRecord
    {
        $record = $this->repository->create($dto->toArray());

        if ($this->thresholdChecker->isBreached($record)) {
            event(new PollutionThresholdBreached($record));
        }

        return $record;
    }
}
```

### 6.3 Repository Pattern Example

```php
// app/Modules/PollutionRecord/Repositories/PollutionRecordRepository.php

class PollutionRecordRepository implements PollutionRecordRepositoryInterface
{
    public function getByStation(int $stationId, array $filters = []): LengthAwarePaginator
    {
        return PollutionRecord::query()
            ->where('station_id', $stationId)
            ->when($filters['from'] ?? null, fn($q, $v) => $q->whereDate('recorded_at', '>=', $v))
            ->when($filters['to'] ?? null, fn($q, $v) => $q->whereDate('recorded_at', '<=', $v))
            ->latest('recorded_at')
            ->paginate(50);
    }
}
```

---

## 7. Database Layer

- **Primary Database:** MySQL 8.0
- **ORM:** Laravel Eloquent
- **Migrations:** Laravel migrations (versioned, reversible)
- **Seeders:** Environment-specific seeders (dev, staging, prod)

### Key Design Decisions

| Decision | Rationale |
|----------|-----------|
| Soft deletes on core tables | Preserve data for audit purposes |
| `recorded_at` vs `created_at` | Sensors report historical timestamps |
| Polymorphic `auditable` log | Single audit table covers all models |
| JSON column for `metadata` | Flexible extra fields for different sensor types |
| Indexed `station_id + recorded_at` | Optimizes time-series range queries |

See [DATABASE_DESIGN.md](./DATABASE_DESIGN.md) for the full schema.

---

## 8. Caching Strategy

| Cache Target | Driver | TTL | Invalidation |
|-------------|--------|-----|--------------|
| Dashboard KPI stats | Redis | 5 min | On new record insert |
| Station list (all) | Redis | 30 min | On station CRUD |
| Industry compliance summary | Redis | 15 min | On compliance update |
| User permissions | Redis | 60 min | On role change |
| Report data (heavy queries) | Redis | 24 hr | On manual trigger |

```php
// Cache-aside pattern in Service
$stats = Cache::remember('dashboard.stats', now()->addMinutes(5), function () {
    return $this->repository->getDashboardStats();
});
```

---

## 9. Queue & Background Jobs

All time-consuming or non-critical operations are deferred to queues.

### Queue Channels

| Queue Name | Jobs | Workers |
|-----------|------|---------|
| `default` | General tasks | 2 |
| `sensor-data` | Bulk IoT data ingestion | 3 |
| `alerts` | Alert dispatch, notifications | 2 |
| `reports` | PDF/Excel generation | 1 |
| `emails` | Email sending | 2 |

### Key Jobs

| Job | Trigger | Queue |
|-----|---------|-------|
| `ProcessSensorDataJob` | API batch upload | `sensor-data` |
| `SendAlertNotificationJob` | Threshold breach event | `alerts` |
| `GenerateReportJob` | User request / schedule | `reports` |
| `SendScheduledReportJob` | Daily cron | `emails` |
| `SyncComplianceStatusJob` | Nightly cron | `default` |

---

## 10. Real-time & Broadcasting

```
Laravel Event → Broadcasting → Reverb (WebSocket Server)
                                      │
                                      ▼
                              Browser (Echo.js)
                                      │
                               ┌──────┴────────┐
                               │  Alpine.js    │
                               │  updates DOM  │
                               └───────────────┘
```

### Broadcast Channels

| Channel | Event | Subscribers |
|---------|-------|-------------|
| `public.alerts` | `PollutionThresholdBreached` | All authenticated users |
| `station.{id}` | `SensorDataReceived` | Dashboard / station page |
| `inspection.{id}` | `InspectionStatusUpdated` | Assigned inspector |
| `user.{id}` | `NotificationSent` | Individual user |

---

## 11. Authentication & Authorization

### Authentication
- **Driver:** Laravel Sanctum
- Web sessions use cookie-based auth (standard Laravel session)
- API consumers use Bearer token (Sanctum Personal Access Tokens)

### Roles & Permissions (Spatie Laravel-Permission)

| Role | Capabilities |
|------|-------------|
| `super-admin` | Full system access |
| `admin` | Manage users, stations, industries; view all data |
| `inspector` | Manage own inspections, submit records |
| `analyst` | Read all data, generate reports |
| `industry-user` | View own compliance data, submit self-reports |

### Policy-based Authorization

Every module has a `Policy` class. Controllers call `$this->authorize()` before acting.

```php
// Example: Only admins and inspectors can create pollution records
class PollutionRecordPolicy
{
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'inspector']);
    }
}
```

---

## 12. File Storage

| File Type | Disk | Path Pattern |
|-----------|------|-------------|
| Inspection photos | `local` / S3 | `inspections/{id}/photos/` |
| Industry documents | `local` / S3 | `industries/{id}/docs/` |
| Generated reports | `local` / S3 | `reports/{year}/{month}/` |
| Sensor data uploads | `local` | `uploads/sensor-data/` |

All file URLs are signed for private access.

---

## 13. External Integrations

| Integration | Purpose | Method |
|-------------|---------|--------|
| **SMTP / Mailgun** | Email notifications | Laravel Mail |
| **Twilio / SMS Gateway** | SMS alerts | HTTP API via Service |
| **IoT Sensor API** | Pull sensor readings | Scheduled HTTP job |
| **Weather API** (optional) | Correlate pollution with weather | HTTP Client |
| **Google Maps / Leaflet** | Map display | JavaScript frontend |
| **AWS S3** (optional) | File storage in production | Laravel Filesystem |

---

## 14. Security Architecture

| Concern | Mitigation |
|---------|-----------|
| **SQL Injection** | Eloquent ORM + parameterized queries only |
| **XSS** | Blade auto-escaping; CSP headers |
| **CSRF** | Laravel CSRF middleware on all state-changing routes |
| **Rate Limiting** | `ThrottleRequests` middleware on API routes |
| **Mass Assignment** | Explicit `$fillable` on all models |
| **Broken Auth** | Sanctum tokens with expiry; session rotation on login |
| **Sensitive Data** | `.env` secrets never committed; encrypted in production |
| **File Upload** | Mime-type validation; stored outside web root |
| **Audit Trail** | Every create/update/delete logged to `audit_logs` |

---

## 15. Deployment Architecture

### Production Environment

```
Internet
    │
    ▼
CloudFlare (CDN + DDoS protection)
    │
    ▼
Load Balancer (Nginx)
    │
    ├──▶ App Server 1 (Laravel + PHP-FPM)
    ├──▶ App Server 2 (Laravel + PHP-FPM)
    │
    ├──▶ Queue Worker Server (php artisan queue:work)
    └──▶ WebSocket Server  (php artisan reverb:start)
         │
         ├──▶ MySQL 8.0 Primary + Read Replica
         ├──▶ Redis Cluster (Cache + Queues + Sessions)
         └──▶ S3-compatible Storage
```

### CI/CD Pipeline

```
Git Push (main branch)
    │
    ▼
GitHub Actions / CI
  ├── Run PHPUnit tests
  ├── Run PHPStan static analysis
  ├── Run npm build
  └── If all pass → deploy
         │
         ▼
     Zero-downtime deploy
     (php artisan down → git pull → composer install
      → migrate → cache clear → php artisan up)
```

---

## 16. Directory Structure

```
pollution-control-center/
├── app/
│   ├── Console/
│   │   └── Commands/          # Custom Artisan commands
│   ├── Events/                # Global events
│   ├── Exceptions/
│   │   └── Handler.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Controller.php # Base controller
│   │   ├── Middleware/
│   │   └── Kernel.php
│   ├── Modules/               # Feature modules (see §4)
│   │   ├── Alert/
│   │   ├── AuditLog/
│   │   ├── Dashboard/
│   │   ├── Industry/
│   │   ├── Inspection/
│   │   ├── MonitoringStation/
│   │   ├── PollutionRecord/
│   │   ├── Report/
│   │   └── User/
│   ├── Providers/
│   └── Support/
│       ├── DTOs/              # Data Transfer Objects
│       ├── Enums/             # PHP 8.1+ Enums
│       └── Helpers/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── web.php
│   ├── api.php
│   └── console.php
├── storage/
├── tests/
│   ├── Feature/
│   └── Unit/
├── ARCHITECTURE.md
├── DATABASE_DESIGN.md
├── API_DESIGN.md
├── DEVELOPMENT_GUIDELINES.md
└── README.md
```

---

*Document maintained by the PCC core engineering team. Update this document whenever a significant architectural decision is made.*
