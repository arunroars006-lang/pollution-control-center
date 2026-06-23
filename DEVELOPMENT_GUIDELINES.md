# Development Guidelines — Pollution Control Center (PCC)

**Version:** 1.0.0  
**Date:** June 2026  
**Stack:** Laravel 11 · PHP 8.3+ · JavaScript · MySQL 8 · Redis

---

## Table of Contents

1. [Development Environment Setup](#1-development-environment-setup)
2. [Coding Standards — PHP / Laravel](#2-coding-standards--php--laravel)
3. [Coding Standards — JavaScript](#3-coding-standards--javascript)
4. [Naming Conventions](#4-naming-conventions)
5. [Git Workflow](#5-git-workflow)
6. [Database Guidelines](#6-database-guidelines)
7. [Testing Guidelines](#7-testing-guidelines)
8. [Security Guidelines](#8-security-guidelines)
9. [Performance Guidelines](#9-performance-guidelines)
10. [Code Review Checklist](#10-code-review-checklist)
11. [Deployment Process](#11-deployment-process)
12. [Debugging & Logging](#12-debugging--logging)

---

## 1. Development Environment Setup

### Required Tools

| Tool | Version | Install |
|------|---------|---------|
| PHP | >= 8.3 | `sudo apt install php8.3-fpm` |
| Composer | >= 2.x | https://getcomposer.org |
| Node.js | >= 20.x | https://nodejs.org |
| MySQL | 8.0 | `sudo apt install mysql-server` |
| Redis | >= 7.x | `sudo apt install redis-server` |
| Git | >= 2.x | `sudo apt install git` |

### Initial Setup

```bash
# 1. Clone the repository
git clone https://github.com/your-org/pollution-control-center.git
cd pollution-control-center

# 2. Install PHP dependencies
composer install

# 3. Install JS dependencies
npm install

# 4. Set up environment
cp .env.example .env
php artisan key:generate

# 5. Configure database in .env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pcc_dev
DB_USERNAME=root
DB_PASSWORD=secret

# 6. Run migrations and seed dev data
php artisan migrate:fresh --seed

# 7. Start all dev services
php artisan serve        # http://localhost:8000
npm run dev              # Vite HMR
php artisan queue:work   # Background jobs
php artisan reverb:start # WebSocket (optional)
```

### IDE Recommendations

- **VSCode / Cursor** with extensions:
  - PHP Intelephense
  - Laravel Extra Intellisense
  - Tailwind CSS IntelliSense
  - GitLens
  - EditorConfig for VS Code

### `.env` Key Variables

```env
APP_NAME="Pollution Control Center"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pcc_dev
DB_USERNAME=root
DB_PASSWORD=

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

BROADCAST_CONNECTION=reverb

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025

REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

---

## 2. Coding Standards — PHP / Laravel

### PSR Standards

Follow **PSR-12** coding style. Use Laravel Pint for automatic formatting:

```bash
./vendor/bin/pint               # Format all files
./vendor/bin/pint --dirty       # Only modified files
```

### PHP Rules

```php
// ✅ Use typed properties and return types
class PollutionRecordService
{
    public function store(StorePollutionRecordDTO $dto): PollutionRecord
    {
        // ...
    }
}

// ✅ Use PHP 8+ named arguments where it improves clarity
$record = PollutionRecord::create(
    station_id: $dto->stationId,
    value: $dto->value,
    recorded_at: $dto->recordedAt,
);

// ✅ Use match() over switch for exhaustive checks
$label = match($record->severity) {
    'normal'   => 'Safe',
    'warning'  => 'Caution',
    'critical' => 'Danger',
    'extreme'  => 'Emergency',
};

// ✅ Use readonly properties and constructor promotion
class StorePollutionRecordDTO
{
    public function __construct(
        public readonly int $stationId,
        public readonly float $value,
        public readonly Carbon $recordedAt,
    ) {}
}

// ❌ Never use array() — use short syntax []
$data = array('key' => 'value');  // Bad
$data = ['key' => 'value'];       // Good
```

### Laravel Conventions

```php
// ✅ Thin controllers — delegate all logic to services
class PollutionRecordController extends Controller
{
    public function store(StorePollutionRecordRequest $request): JsonResponse
    {
        $record = $this->service->store(
            StorePollutionRecordDTO::fromRequest($request)
        );

        return response()->json([
            'success' => true,
            'data'    => new PollutionRecordResource($record),
        ], 201);
    }
}

// ✅ Always use FormRequest for validation
class StorePollutionRecordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'station_id'        => ['required', 'uuid', 'exists:monitoring_stations,public_id'],
            'pollutant_type_id' => ['required', 'uuid', 'exists:pollutant_types,public_id'],
            'value'             => ['required', 'numeric', 'min:0'],
            'recorded_at'       => ['required', 'date', 'before_or_equal:now'],
        ];
    }
}

// ✅ Use API Resources for all JSON responses
class PollutionRecordResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->public_id,
            'value'          => $this->value,
            'severity'       => $this->severity,
            'recorded_at'    => $this->recorded_at->toISOString(),
            'station'        => new MonitoringStationResource($this->whenLoaded('station')),
            'pollutant_type' => new PollutantTypeResource($this->whenLoaded('pollutantType')),
        ];
    }
}
```

### Model Rules

```php
// ✅ Always define $fillable explicitly
protected $fillable = ['station_id', 'pollutant_type_id', 'value', 'recorded_at'];

// ✅ Never use $guarded = [] in production code

// ✅ Define $casts for type safety
protected $casts = [
    'value'       => 'decimal:4',
    'recorded_at' => 'datetime',
    'metadata'    => 'array',
    'verified'    => 'boolean',
];

// ✅ Models: only relationships, scopes, casts, accessors
// ❌ Never put business logic in models
```

---

## 3. Coding Standards — JavaScript

### Style

- Use **ESLint** with the project config: `npm run lint`
- Use **Prettier** for formatting: `npm run format`
- Use `const` by default; `let` only when reassignment is needed; never `var`
- Use arrow functions for callbacks

### Ajax / API Calls (Axios)

```javascript
// ✅ Always handle errors explicitly
async function fetchPollutionRecords(stationId, filters = {}) {
    try {
        const response = await axios.get(`/api/v1/pollution-records`, {
            params: { station_id: stationId, ...filters }
        });
        return response.data;
    } catch (error) {
        if (error.response?.status === 422) {
            handleValidationErrors(error.response.data.errors);
        } else {
            showErrorToast('Failed to load pollution records.');
        }
        throw error;
    }
}

// ✅ Use async/await, not .then() chains
```

### Alpine.js Components

```html
<!-- ✅ Use x-data for component state -->
<div x-data="pollutionChart()">
    <canvas x-ref="chart"></canvas>
</div>

<script>
function pollutionChart() {
    return {
        chart: null,
        async init() {
            const data = await fetchPollutionTrend();
            this.chart = new Chart(this.$refs.chart, buildChartConfig(data));
        }
    };
}
</script>
```

---

## 4. Naming Conventions

### PHP / Laravel

| Item | Convention | Example |
|------|-----------|---------|
| Classes | PascalCase | `PollutionRecordService` |
| Methods | camelCase | `getByStation()` |
| Variables | camelCase | `$stationId` |
| Database columns | snake_case | `recorded_at` |
| Migration files | snake_case timestamp | `2026_06_01_create_pollution_records_table` |
| Routes (web) | kebab-case | `/pollution-records/{id}` |
| Route names | dot notation | `pollution-records.store` |
| Blade views | kebab-case | `pollution-records/index.blade.php` |
| Config keys | snake_case | `config('pcc.alert_cooldown')` |
| Events | PastTense | `PollutionThresholdBreached` |
| Listeners | VerbNoun | `SendAlertNotification` |
| Jobs | VerbNoun | `ProcessSensorDataJob` |
| Policies | ModelPolicy | `PollutionRecordPolicy` |

### JavaScript

| Item | Convention | Example |
|------|-----------|---------|
| Files | kebab-case | `pollution-chart.js` |
| Functions | camelCase | `fetchPollutionRecords()` |
| Variables | camelCase | `stationData` |
| Constants | UPPER_SNAKE | `MAX_CHART_POINTS` |
| CSS classes | kebab-case | `alert-badge--critical` |

### Database

| Item | Convention | Example |
|------|-----------|---------|
| Tables | snake_case plural | `pollution_records` |
| Columns | snake_case | `recorded_at` |
| Foreign keys | `{table_singular}_id` | `station_id` |
| Indexes | `idx_{table}_{columns}` | `idx_records_station_time` |
| Pivot tables | alphabetical singular | `industry_user` |

---

## 5. Git Workflow

### Branch Strategy (GitHub Flow)

```
main (production-ready)
  └── develop (integration)
       ├── feature/add-bulk-sensor-upload
       ├── feature/inspection-pdf-export
       ├── fix/alert-duplicate-notification
       └── hotfix/critical-threshold-check
```

### Branch Naming

```
feature/short-description
fix/short-description
hotfix/short-description
chore/short-description
refactor/short-description
docs/short-description
```

### Commit Message Format (Conventional Commits)

```
<type>(<scope>): <short description>

[optional body]

[optional footer]
```

**Types:** `feat` · `fix` · `hotfix` · `refactor` · `test` · `docs` · `chore` · `style`

**Examples:**
```bash
feat(pollution-records): add batch sensor data upload endpoint
fix(alerts): prevent duplicate alerts within cooldown window
refactor(inspection): extract finding creation into service class
docs(api): add webhook event documentation
chore(deps): upgrade laravel/sanctum to v4.0
```

### Pull Request Process

1. Branch off `develop` for features; `main` for hotfixes
2. Keep PRs small and focused (< 400 lines changed preferred)
3. Write a clear PR description: **What**, **Why**, **How to test**
4. All CI checks must pass before merge
5. Require at least **1 approval** from another developer
6. Squash-merge feature branches into `develop`
7. `develop` → `main` via PR after QA sign-off

---

## 6. Database Guidelines

### Migrations

```php
// ✅ Always add rollback logic in down()
public function down(): void
{
    Schema::dropIfExists('pollution_records');
}

// ✅ Add indexes in migration, not manually
$table->index(['station_id', 'recorded_at'], 'idx_records_station_time');

// ✅ Use nullable() explicitly for optional fields
$table->string('notes')->nullable();

// ❌ Never modify existing migrations in production
// Create a new migration to alter columns instead
```

### Eloquent Best Practices

```php
// ✅ Always eager-load to avoid N+1
$records = PollutionRecord::with(['station', 'pollutantType'])
    ->where('severity', 'critical')
    ->paginate(25);

// ✅ Use chunk() for processing large datasets
PollutionRecord::where('verified', false)
    ->chunk(200, function (Collection $records) {
        $records->each(fn($record) => $this->verifyRecord($record));
    });

// ✅ Use query scopes for reusable conditions
// In Model:
public function scopeCritical(Builder $query): Builder
{
    return $query->where('severity', 'critical');
}
// Usage:
PollutionRecord::critical()->latest('recorded_at')->get();

// ❌ Never use DB::statement() for DML unless absolutely necessary
```

### Seeders

- `DatabaseSeeder` calls module-specific seeders
- `RolesAndPermissionsSeeder` always runs first
- Dev seeders create realistic fake data with Faker
- Never seed production-specific data in `DatabaseSeeder`

```bash
php artisan migrate:fresh --seed          # Reset + seed all
php artisan db:seed --class=ZoneSeeder   # Run specific seeder
```

---

## 7. Testing Guidelines

### Structure

```
tests/
├── Feature/                    # HTTP + integration tests
│   ├── Auth/
│   ├── PollutionRecord/
│   │   ├── StorePollutionRecordTest.php
│   │   └── BatchUploadTest.php
│   ├── Alert/
│   └── Inspection/
└── Unit/                       # Pure logic tests
    ├── Services/
    │   ├── PollutionRecordServiceTest.php
    │   └── ThresholdCheckerServiceTest.php
    └── Support/
        └── DTOs/
```

### Feature Test Example

```php
class StorePollutionRecordTest extends TestCase
{
    use RefreshDatabase;

    public function test_inspector_can_submit_pollution_record(): void
    {
        $inspector = User::factory()->withRole('inspector')->create();
        $station   = MonitoringStation::factory()->active()->create();
        $pollutant = PollutantType::factory()->create(['code' => 'PM25']);

        $this->actingAs($inspector)
            ->postJson('/api/v1/pollution-records', [
                'station_id'        => $station->public_id,
                'pollutant_type_id' => $pollutant->public_id,
                'value'             => 145.5,
                'recorded_at'       => now()->toISOString(),
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.severity', 'critical')
            ->assertJsonStructure(['success', 'data' => ['id', 'value', 'severity']]);

        $this->assertDatabaseHas('pollution_records', [
            'station_id' => $station->id,
            'value'      => 145.5,
        ]);
    }

    public function test_industry_user_cannot_submit_pollution_record(): void
    {
        $industryUser = User::factory()->withRole('industry-user')->create();

        $this->actingAs($industryUser)
            ->postJson('/api/v1/pollution-records', [])
            ->assertForbidden();
    }
}
```

### Running Tests

```bash
php artisan test                          # All tests
php artisan test --filter StorePollution  # Specific test
php artisan test --parallel              # Parallel (faster)
php artisan test --coverage              # With coverage
```

### Minimum Coverage Target

| Layer | Target |
|-------|--------|
| Services (business logic) | 90% |
| Feature tests (API endpoints) | 80% |
| Controllers | 70% (via feature tests) |
| Models | 60% |

---

## 8. Security Guidelines

```php
// ✅ Always authorize in controllers using policies
$this->authorize('create', PollutionRecord::class);

// ✅ Use $fillable, never $guarded = []
protected $fillable = ['station_id', 'value', 'recorded_at'];

// ✅ Never expose internal IDs in API responses — use public_id
return ['id' => $this->public_id];

// ✅ Validate and sanitize all inputs via FormRequest
// ✅ Use signed URLs for file downloads
$url = Storage::temporaryUrl($report->file_path, now()->addHours(1));

// ❌ Never put secrets in code — always use .env
// ❌ Never commit .env files
// ❌ Never log sensitive data (passwords, tokens)
```

### Security Checklist

- [ ] CSRF protection enabled on all web routes
- [ ] Rate limiting on login and API endpoints
- [ ] SQL queries use Eloquent or query builder (no raw interpolation)
- [ ] File uploads validated for mime type and size
- [ ] Sensitive routes behind `auth:sanctum` middleware
- [ ] All user inputs validated before use
- [ ] Passwords hashed with `bcrypt` (Laravel default)
- [ ] API tokens have expiry configured

---

## 9. Performance Guidelines

### Caching

```php
// ✅ Cache expensive queries
$stats = Cache::remember('dashboard.stats', now()->addMinutes(5), function () {
    return $this->dashboardRepository->getStats();
});

// ✅ Invalidate cache on data change
Cache::forget('dashboard.stats');

// ✅ Use cache tags for grouped invalidation
Cache::tags(['stations', 'zone-3'])->remember('stations.zone.3', 1800, fn() => ...);
Cache::tags(['stations'])->flush();
```

### Query Optimization

```php
// ✅ Always eager-load relationships
->with(['station:id,public_id,name', 'pollutantType:id,code,name'])

// ✅ Select only needed columns
->select(['id', 'station_id', 'value', 'severity', 'recorded_at'])

// ✅ Use paginate() on large datasets — never get() without limit
->paginate(50)

// ✅ Use DB::transaction() for multiple writes
DB::transaction(function () use ($data) {
    $inspection = $this->inspectionRepo->create($data);
    $this->auditLog->record($inspection, 'created');
});
```

### Frontend Performance

- Lazy-load chart libraries (Chart.js) only on pages that need them
- Debounce search inputs (300ms)
- Use Vite code-splitting for large modules
- Compress images before upload; serve WebP where possible
- Enable Nginx gzip for JS/CSS assets

---

## 10. Code Review Checklist

Before submitting a PR, verify:

### Functionality
- [ ] Feature works as described
- [ ] Edge cases handled (empty state, null values, permissions)
- [ ] No hard-coded values — use config or constants

### Code Quality
- [ ] PSR-12 compliant (Pint passes)
- [ ] No unused imports or dead code
- [ ] No `var_dump`, `dd()`, `dump()` left in code
- [ ] No `TODO` or `FIXME` without tracking issue number

### Security
- [ ] Authorization checked before data access
- [ ] All user inputs validated
- [ ] No sensitive data in logs

### Database
- [ ] New queries are eager-loaded
- [ ] New columns have appropriate indexes
- [ ] Migrations have `down()` method

### Testing
- [ ] Feature tests cover the happy path
- [ ] Feature tests cover 403/422 cases
- [ ] All existing tests pass

### Documentation
- [ ] PHPDoc added for complex methods
- [ ] README/ARCHITECTURE updated if major change

---

## 11. Deployment Process

### Environments

| Environment | Branch | URL |
|-------------|--------|-----|
| Local | any | http://localhost:8000 |
| Staging | `develop` | https://staging.pcc.gov |
| Production | `main` | https://pcc.gov |

### Zero-Downtime Deploy Script

```bash
#!/bin/bash
php artisan down --render="errors.503"    # Maintenance mode (shows custom page)

git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build

php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan icons:cache

php artisan queue:restart                  # Gracefully restart workers
php artisan up                             # Bring app back online
```

### CI/CD (GitHub Actions)

```yaml
# .github/workflows/deploy.yml (summary)
on:
  push:
    branches: [main]
jobs:
  test:
    - composer install
    - php artisan test --parallel
    - npm ci && npm run build
  deploy:
    needs: test
    - SSH into server and run deploy.sh
```

---

## 12. Debugging & Logging

### Log Channels

| Channel | When to Use | Level |
|---------|-------------|-------|
| `stack` (default) | General application logs | info+ |
| `alert` | Threshold breach events | warning+ |
| `sensor` | Sensor data ingestion | debug |
| `audit` | Compliance-critical activity | info+ |

```php
// ✅ Use context for structured logs
Log::channel('alert')->warning('Threshold breached', [
    'station_id'  => $station->public_id,
    'pollutant'   => $pollutant->code,
    'value'       => $record->value,
    'threshold'   => $rule->threshold_value,
]);

// ❌ Never log personal data or credentials
Log::info('User authenticated', ['email' => $user->email]);  // Bad
Log::info('User authenticated', ['user_id' => $user->id]);   // Good
```

### Debugging Tools

```bash
# Laravel Telescope (local only — never in production)
php artisan telescope:install

# Tail logs
tail -f storage/logs/laravel.log

# Debug queue jobs
php artisan queue:work --verbose

# Check failed jobs
php artisan queue:failed
php artisan queue:retry all
```

---

*These guidelines are living documents. Propose updates via PR to this file. Last updated: June 2026.*
