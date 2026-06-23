# Database Design — Pollution Control Center (PCC)

**Version:** 1.0.0  
**Date:** June 2026  
**Database:** MySQL 8.0  
**ORM:** Laravel 11 Eloquent

---

## Table of Contents

1. [Design Principles](#1-design-principles)
2. [Entity Relationship Overview](#2-entity-relationship-overview)
3. [Table Definitions](#3-table-definitions)
4. [Relationships Summary](#4-relationships-summary)
5. [Enums & Lookup Values](#5-enums--lookup-values)
6. [Indexing Strategy](#6-indexing-strategy)
7. [Migration Order](#7-migration-order)

---

## 1. Design Principles

| Principle | Implementation |
|-----------|---------------|
| Soft deletes | All core tables use `deleted_at` (no hard deletes) |
| Timestamps | Every table has `created_at` / `updated_at` |
| UUID vs Auto-increment | Auto-increment PKs internally; UUID `public_id` for external references |
| Audit trail | All write operations logged to `audit_logs` |
| JSON metadata | `metadata` JSON column on records with flexible sensor data |
| Normalized data | Lookup values in dedicated tables (zones, pollutant types) |
| No stored procedures | All logic in Laravel application layer |

---

## 2. Entity Relationship Overview

```
users ─────────────────────────────────────────────────────────┐
  │                                                             │
  │ (created_by)                                               │
  ▼                                                             │
zones ──────────────────────────────────────────────────────┐  │
  │                                                          │  │
  ▼                                                          │  │
monitoring_stations ────────────────────────────────────┐   │  │
  │                                                      │   │  │
  │ (station_id)                                         │   │  │
  ▼                                                      │   │  │
pollution_records ─────────────────── pollutant_types   │   │  │
  │                                                      │   │  │
  ▼                                                      │   │  │
alert_rules ──▶ alerts ──▶ alert_notifications          │   │  │
                                                         │   │  │
industries ─────────────────────────────────────────────┘   │  │
  │ (industry_id)                                            │  │
  ▼                                                          │  │
inspections ◀──────────────────────────────────────────┘   │
  │                                                          │
  ▼                                                          │
inspection_findings                                          │
                                                             │
reports ─────────────────────────────────────────────────────┘
audit_logs (polymorphic ─ all models)
notifications (Laravel default)
```

---

## 3. Table Definitions

### 3.1 `users`

```sql
CREATE TABLE users (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    public_id       CHAR(36) NOT NULL UNIQUE DEFAULT (UUID()),
    name            VARCHAR(255) NOT NULL,
    email           VARCHAR(255) NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,
    phone           VARCHAR(20) NULL,
    avatar          VARCHAR(500) NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    email_verified_at TIMESTAMP NULL,
    remember_token  VARCHAR(100) NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    deleted_at      TIMESTAMP NULL
);
```

**Eloquent Relations:** `hasMany(Inspection)`, `hasMany(PollutionRecord)`, `hasMany(Report)`, `hasMany(AuditLog)`  
**Roles:** Managed by `model_has_roles` (Spatie package)

---

### 3.2 `zones`

Geographic administrative zones (district, city, region).

```sql
CREATE TABLE zones (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(255) NOT NULL,
    code            VARCHAR(50) NOT NULL UNIQUE,
    parent_id       BIGINT UNSIGNED NULL,
    type            ENUM('country','state','district','city','area') NOT NULL,
    latitude        DECIMAL(10,8) NULL,
    longitude       DECIMAL(11,8) NULL,
    geojson         JSON NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    deleted_at      TIMESTAMP NULL,
    FOREIGN KEY (parent_id) REFERENCES zones(id) ON DELETE SET NULL
);
```

---

### 3.3 `monitoring_stations`

Sensor stations located at a geographic point within a zone.

```sql
CREATE TABLE monitoring_stations (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    public_id       CHAR(36) NOT NULL UNIQUE DEFAULT (UUID()),
    zone_id         BIGINT UNSIGNED NOT NULL,
    name            VARCHAR(255) NOT NULL,
    code            VARCHAR(100) NOT NULL UNIQUE,
    type            ENUM('air','water','soil','noise','multi') NOT NULL DEFAULT 'air',
    latitude        DECIMAL(10,8) NOT NULL,
    longitude       DECIMAL(11,8) NOT NULL,
    address         TEXT NULL,
    status          ENUM('active','inactive','maintenance','offline') NOT NULL DEFAULT 'active',
    installed_at    DATE NULL,
    last_reading_at TIMESTAMP NULL,
    metadata        JSON NULL,
    created_by      BIGINT UNSIGNED NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    deleted_at      TIMESTAMP NULL,
    FOREIGN KEY (zone_id) REFERENCES zones(id),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);
```

---

### 3.4 `pollutant_types`

Lookup table for types of pollutants (PM2.5, CO2, BOD, pH, etc.).

```sql
CREATE TABLE pollutant_types (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(255) NOT NULL,
    code            VARCHAR(50) NOT NULL UNIQUE,
    category        ENUM('air','water','soil','noise') NOT NULL,
    unit            VARCHAR(50) NOT NULL,
    description     TEXT NULL,
    safe_min        DECIMAL(12,4) NULL,
    safe_max        DECIMAL(12,4) NULL,
    warning_max     DECIMAL(12,4) NULL,
    critical_max    DECIMAL(12,4) NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL
);
```

**Seeded Examples:**

| code | name | unit | category |
|------|------|------|----------|
| `PM25` | PM2.5 Particulate Matter | µg/m³ | air |
| `PM10` | PM10 Particulate Matter | µg/m³ | air |
| `CO2` | Carbon Dioxide | ppm | air |
| `NO2` | Nitrogen Dioxide | µg/m³ | air |
| `SO2` | Sulfur Dioxide | µg/m³ | air |
| `AQI` | Air Quality Index | index | air |
| `PH` | pH Level | pH | water |
| `BOD` | Biochemical Oxygen Demand | mg/L | water |
| `DO` | Dissolved Oxygen | mg/L | water |
| `TDS` | Total Dissolved Solids | mg/L | water |
| `NOISE_DB` | Noise Level | dB | noise |

---

### 3.5 `pollution_records`

Core time-series table storing pollution readings.

```sql
CREATE TABLE pollution_records (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    public_id        CHAR(36) NOT NULL UNIQUE DEFAULT (UUID()),
    station_id       BIGINT UNSIGNED NOT NULL,
    pollutant_type_id BIGINT UNSIGNED NOT NULL,
    value            DECIMAL(14,4) NOT NULL,
    unit             VARCHAR(50) NOT NULL,
    severity         ENUM('normal','warning','critical','extreme') NOT NULL DEFAULT 'normal',
    source           ENUM('sensor','manual','imported','api') NOT NULL DEFAULT 'sensor',
    recorded_at      TIMESTAMP NOT NULL,
    submitted_by     BIGINT UNSIGNED NULL,
    verified         TINYINT(1) NOT NULL DEFAULT 0,
    verified_by      BIGINT UNSIGNED NULL,
    verified_at      TIMESTAMP NULL,
    notes            TEXT NULL,
    metadata         JSON NULL,
    created_at       TIMESTAMP NULL,
    updated_at       TIMESTAMP NULL,
    deleted_at       TIMESTAMP NULL,
    FOREIGN KEY (station_id)        REFERENCES monitoring_stations(id),
    FOREIGN KEY (pollutant_type_id) REFERENCES pollutant_types(id),
    FOREIGN KEY (submitted_by)      REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (verified_by)       REFERENCES users(id) ON DELETE SET NULL
);
```

**Key Indexes:** `(station_id, recorded_at)`, `(pollutant_type_id, recorded_at)`, `(severity, recorded_at)`

---

### 3.6 `industries`

```sql
CREATE TABLE industries (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    public_id         CHAR(36) NOT NULL UNIQUE DEFAULT (UUID()),
    zone_id           BIGINT UNSIGNED NOT NULL,
    name              VARCHAR(255) NOT NULL,
    registration_no   VARCHAR(100) NOT NULL UNIQUE,
    type              VARCHAR(100) NOT NULL,
    category          ENUM('red','orange','green','white') NOT NULL DEFAULT 'orange',
    contact_person    VARCHAR(255) NULL,
    contact_email     VARCHAR(255) NULL,
    contact_phone     VARCHAR(20) NULL,
    address           TEXT NULL,
    latitude          DECIMAL(10,8) NULL,
    longitude         DECIMAL(11,8) NULL,
    license_no        VARCHAR(100) NULL,
    license_expiry    DATE NULL,
    compliance_status ENUM('compliant','non_compliant','under_review','suspended') NOT NULL DEFAULT 'under_review',
    last_inspection_at DATE NULL,
    is_active         TINYINT(1) NOT NULL DEFAULT 1,
    created_by        BIGINT UNSIGNED NULL,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL,
    deleted_at        TIMESTAMP NULL,
    FOREIGN KEY (zone_id)     REFERENCES zones(id),
    FOREIGN KEY (created_by)  REFERENCES users(id) ON DELETE SET NULL
);
```

**Industry Categories (Color Code):**
- `red` — Highly polluting (chemical, cement, paper)
- `orange` — Moderately polluting (food processing, textiles)
- `green` — Low polluting (electronics assembly)
- `white` — Minimal pollution (software, education)

---

### 3.7 `industry_documents`

```sql
CREATE TABLE industry_documents (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    industry_id  BIGINT UNSIGNED NOT NULL,
    type         ENUM('license','consent','noc','inspection_report','other') NOT NULL,
    title        VARCHAR(255) NOT NULL,
    file_path    VARCHAR(1000) NOT NULL,
    file_size    INT UNSIGNED NULL,
    mime_type    VARCHAR(100) NULL,
    expiry_date  DATE NULL,
    uploaded_by  BIGINT UNSIGNED NULL,
    created_at   TIMESTAMP NULL,
    updated_at   TIMESTAMP NULL,
    FOREIGN KEY (industry_id) REFERENCES industries(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
);
```

---

### 3.8 `inspections`

```sql
CREATE TABLE inspections (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    public_id        CHAR(36) NOT NULL UNIQUE DEFAULT (UUID()),
    industry_id      BIGINT UNSIGNED NOT NULL,
    scheduled_date   DATE NOT NULL,
    conducted_date   DATE NULL,
    assigned_to      BIGINT UNSIGNED NOT NULL,
    created_by       BIGINT UNSIGNED NOT NULL,
    status           ENUM('scheduled','in_progress','completed','cancelled','missed') NOT NULL DEFAULT 'scheduled',
    type             ENUM('routine','surprise','follow_up','complaint_based') NOT NULL DEFAULT 'routine',
    priority         ENUM('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
    overall_rating   ENUM('satisfactory','unsatisfactory','needs_improvement') NULL,
    remarks          TEXT NULL,
    location_lat     DECIMAL(10,8) NULL,
    location_lng     DECIMAL(11,8) NULL,
    completed_at     TIMESTAMP NULL,
    created_at       TIMESTAMP NULL,
    updated_at       TIMESTAMP NULL,
    deleted_at       TIMESTAMP NULL,
    FOREIGN KEY (industry_id) REFERENCES industries(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    FOREIGN KEY (created_by)  REFERENCES users(id)
);
```

---

### 3.9 `inspection_findings`

```sql
CREATE TABLE inspection_findings (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    inspection_id   BIGINT UNSIGNED NOT NULL,
    category        VARCHAR(100) NOT NULL,
    description     TEXT NOT NULL,
    severity        ENUM('minor','major','critical') NOT NULL DEFAULT 'minor',
    status          ENUM('open','resolved','acknowledged') NOT NULL DEFAULT 'open',
    due_date        DATE NULL,
    resolved_at     TIMESTAMP NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    FOREIGN KEY (inspection_id) REFERENCES inspections(id) ON DELETE CASCADE
);
```

---

### 3.10 `inspection_photos`

```sql
CREATE TABLE inspection_photos (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    inspection_id BIGINT UNSIGNED NOT NULL,
    file_path     VARCHAR(1000) NOT NULL,
    caption       VARCHAR(500) NULL,
    uploaded_by   BIGINT UNSIGNED NULL,
    created_at    TIMESTAMP NULL,
    FOREIGN KEY (inspection_id) REFERENCES inspections(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by)   REFERENCES users(id) ON DELETE SET NULL
);
```

---

### 3.11 `alert_rules`

Configurable thresholds that trigger alerts.

```sql
CREATE TABLE alert_rules (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name              VARCHAR(255) NOT NULL,
    pollutant_type_id BIGINT UNSIGNED NULL,
    station_id        BIGINT UNSIGNED NULL,
    zone_id           BIGINT UNSIGNED NULL,
    condition         ENUM('gt','lt','gte','lte','eq') NOT NULL DEFAULT 'gt',
    threshold_value   DECIMAL(14,4) NOT NULL,
    severity          ENUM('warning','critical','extreme') NOT NULL DEFAULT 'warning',
    notify_roles      JSON NULL,
    notify_emails     JSON NULL,
    is_active         TINYINT(1) NOT NULL DEFAULT 1,
    cooldown_minutes  INT UNSIGNED NOT NULL DEFAULT 60,
    created_by        BIGINT UNSIGNED NULL,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL,
    FOREIGN KEY (pollutant_type_id) REFERENCES pollutant_types(id) ON DELETE SET NULL,
    FOREIGN KEY (station_id)        REFERENCES monitoring_stations(id) ON DELETE SET NULL,
    FOREIGN KEY (zone_id)           REFERENCES zones(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by)        REFERENCES users(id) ON DELETE SET NULL
);
```

---

### 3.12 `alerts`

```sql
CREATE TABLE alerts (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    public_id        CHAR(36) NOT NULL UNIQUE DEFAULT (UUID()),
    alert_rule_id    BIGINT UNSIGNED NOT NULL,
    pollution_record_id BIGINT UNSIGNED NOT NULL,
    station_id       BIGINT UNSIGNED NOT NULL,
    pollutant_type_id BIGINT UNSIGNED NOT NULL,
    triggered_value  DECIMAL(14,4) NOT NULL,
    threshold_value  DECIMAL(14,4) NOT NULL,
    severity         ENUM('warning','critical','extreme') NOT NULL,
    status           ENUM('open','acknowledged','resolved','false_positive') NOT NULL DEFAULT 'open',
    acknowledged_by  BIGINT UNSIGNED NULL,
    acknowledged_at  TIMESTAMP NULL,
    resolved_by      BIGINT UNSIGNED NULL,
    resolved_at      TIMESTAMP NULL,
    notes            TEXT NULL,
    triggered_at     TIMESTAMP NOT NULL,
    created_at       TIMESTAMP NULL,
    updated_at       TIMESTAMP NULL,
    FOREIGN KEY (alert_rule_id)      REFERENCES alert_rules(id),
    FOREIGN KEY (pollution_record_id) REFERENCES pollution_records(id),
    FOREIGN KEY (station_id)          REFERENCES monitoring_stations(id),
    FOREIGN KEY (pollutant_type_id)   REFERENCES pollutant_types(id),
    FOREIGN KEY (acknowledged_by)     REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (resolved_by)         REFERENCES users(id) ON DELETE SET NULL
);
```

---

### 3.13 `reports`

```sql
CREATE TABLE reports (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    public_id    CHAR(36) NOT NULL UNIQUE DEFAULT (UUID()),
    title        VARCHAR(255) NOT NULL,
    type         ENUM('daily','weekly','monthly','annual','custom','zone','industry') NOT NULL,
    format       ENUM('pdf','excel','csv') NOT NULL DEFAULT 'pdf',
    status       ENUM('pending','processing','completed','failed') NOT NULL DEFAULT 'pending',
    parameters   JSON NULL,
    file_path    VARCHAR(1000) NULL,
    file_size    INT UNSIGNED NULL,
    generated_by BIGINT UNSIGNED NULL,
    generated_at TIMESTAMP NULL,
    expires_at   TIMESTAMP NULL,
    error_message TEXT NULL,
    created_at   TIMESTAMP NULL,
    updated_at   TIMESTAMP NULL,
    FOREIGN KEY (generated_by) REFERENCES users(id) ON DELETE SET NULL
);
```

---

### 3.14 `audit_logs`

Polymorphic activity log for all write operations.

```sql
CREATE TABLE audit_logs (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       BIGINT UNSIGNED NULL,
    auditable_type VARCHAR(255) NOT NULL,
    auditable_id  BIGINT UNSIGNED NOT NULL,
    event         ENUM('created','updated','deleted','restored','login','logout','export') NOT NULL,
    old_values    JSON NULL,
    new_values    JSON NULL,
    ip_address    VARCHAR(45) NULL,
    user_agent    TEXT NULL,
    url           VARCHAR(1000) NULL,
    created_at    TIMESTAMP NULL,
    INDEX idx_auditable (auditable_type, auditable_id),
    INDEX idx_user_event (user_id, event, created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
```

---

### 3.15 `notifications` (Laravel default)

```sql
CREATE TABLE notifications (
    id           CHAR(36) PRIMARY KEY,
    type         VARCHAR(255) NOT NULL,
    notifiable_type VARCHAR(255) NOT NULL,
    notifiable_id BIGINT UNSIGNED NOT NULL,
    data         TEXT NOT NULL,
    read_at      TIMESTAMP NULL,
    created_at   TIMESTAMP NULL,
    updated_at   TIMESTAMP NULL,
    INDEX idx_notifiable (notifiable_type, notifiable_id)
);
```

---

## 4. Relationships Summary

| Model | Relationship | Related Model |
|-------|-------------|---------------|
| `Zone` | hasMany | `MonitoringStation`, `Industry` |
| `Zone` | belongsTo | `Zone` (parent) |
| `MonitoringStation` | belongsTo | `Zone` |
| `MonitoringStation` | hasMany | `PollutionRecord` |
| `PollutionRecord` | belongsTo | `MonitoringStation`, `PollutantType`, `User` (submitted_by) |
| `PollutionRecord` | hasMany | `Alert` |
| `Industry` | belongsTo | `Zone` |
| `Industry` | hasMany | `Inspection`, `IndustryDocument` |
| `Inspection` | belongsTo | `Industry`, `User` (assigned_to) |
| `Inspection` | hasMany | `InspectionFinding`, `InspectionPhoto` |
| `AlertRule` | hasMany | `Alert` |
| `Alert` | belongsTo | `AlertRule`, `PollutionRecord` |
| `Report` | belongsTo | `User` (generated_by) |
| `User` | morphMany | `AuditLog` (via `auditable`) |

---

## 5. Enums & Lookup Values

### Monitoring Station Status
`active` · `inactive` · `maintenance` · `offline`

### Pollution Record Severity
| Severity | Meaning |
|----------|---------|
| `normal` | Within safe limits |
| `warning` | Approaching threshold |
| `critical` | Threshold exceeded |
| `extreme` | Severely exceeded; immediate action required |

### Industry Category (Color Code)
`red` · `orange` · `green` · `white`

### Inspection Status
`scheduled` · `in_progress` · `completed` · `cancelled` · `missed`

### Alert Status
`open` · `acknowledged` · `resolved` · `false_positive`

---

## 6. Indexing Strategy

| Table | Index | Columns | Reason |
|-------|-------|---------|--------|
| `pollution_records` | `idx_station_time` | `(station_id, recorded_at)` | Primary time-series query pattern |
| `pollution_records` | `idx_pollutant_time` | `(pollutant_type_id, recorded_at)` | Filter by pollutant + date range |
| `pollution_records` | `idx_severity` | `(severity, recorded_at)` | Alert dashboard queries |
| `monitoring_stations` | `idx_zone_status` | `(zone_id, status)` | Map / zone filter |
| `industries` | `idx_zone_compliance` | `(zone_id, compliance_status)` | Compliance dashboard |
| `inspections` | `idx_assigned_status` | `(assigned_to, status)` | Inspector's task list |
| `inspections` | `idx_industry_date` | `(industry_id, scheduled_date)` | Industry inspection history |
| `alerts` | `idx_status_triggered` | `(status, triggered_at)` | Open alerts dashboard |
| `audit_logs` | `idx_auditable` | `(auditable_type, auditable_id)` | Entity-level audit trail |

---

## 7. Migration Order

```
1.  create_zones_table
2.  create_users_table
3.  create_pollutant_types_table
4.  create_monitoring_stations_table
5.  create_pollution_records_table
6.  create_industries_table
7.  create_industry_documents_table
8.  create_inspections_table
9.  create_inspection_findings_table
10. create_inspection_photos_table
11. create_alert_rules_table
12. create_alerts_table
13. create_reports_table
14. create_audit_logs_table
15. create_notifications_table
16. (Spatie) create_permission_tables
```

---

*See [ARCHITECTURE.md](./ARCHITECTURE.md) for how the database layer integrates with the application and [API_DESIGN.md](./API_DESIGN.md) for data contracts.*
