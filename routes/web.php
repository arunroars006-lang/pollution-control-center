<?php

use App\Modules\Auth\Controllers\AuthController;
use App\Modules\Analyser\Controllers\AnalyserController;
use App\Modules\Alert\Controllers\AlertController;
use App\Modules\Calibration\Controllers\CalibrationController;
use App\Modules\Dashboard\Controllers\DashboardController;
use App\Modules\Industry\Controllers\IndustryController;
use App\Modules\Inspection\Controllers\InspectionController;
use App\Modules\MonitoringStation\Controllers\MonitoringStationController;
use App\Modules\PollutionRecord\Controllers\PollutionRecordController;
use App\Modules\PollutionTest\Controllers\PollutionTestController;
use App\Modules\Vehicle\Controllers\VehicleController;
use App\Modules\Center\Controllers\CenterController;
use App\Modules\PagePermission\Controllers\PagePermissionController;
use App\Modules\Role\Controllers\RoleController;
use App\Modules\User\Controllers\UserController;
use App\Modules\UserCenter\Controllers\UserCenterController;
use Illuminate\Support\Facades\Route; 

/*
|--------------------------------------------------------------------------
| Guest (Auth) Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::patch('/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('toggle-active');
    });

    // Role management
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('/create', [RoleController::class, 'create'])->name('create');
        Route::post('/', [RoleController::class, 'store'])->name('store');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
        Route::put('/{role}', [RoleController::class, 'update'])->name('update');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
    });

    // Page permissions
    Route::prefix('page-permissions')->name('page-permissions.')->group(function () {
        Route::get('/', [PagePermissionController::class, 'index'])->name('index');
        Route::put('/', [PagePermissionController::class, 'update'])->name('update');
    });

    // User–Center mapping
    Route::prefix('user-centers')->name('user-centers.')->group(function () {
        Route::get('/', [UserCenterController::class, 'index'])->name('index');
        Route::get('/{user}/edit', [UserCenterController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserCenterController::class, 'update'])->name('update');
    });

    // Vehicle registry
    Route::prefix('vehicles')->name('vehicles.')->group(function () {
        Route::get('/', [VehicleController::class, 'index'])->name('index');
        Route::get('/lookup', [VehicleController::class, 'lookup'])->name('lookup');
        Route::get('/{vehicle}', [VehicleController::class, 'show'])->name('show');
    });

    // Pollution tests (PUC)
    Route::prefix('pollution-tests')->name('pollution-tests.')->group(function () {
        Route::get('/', [PollutionTestController::class, 'index'])->name('index');
        Route::get('/create', [PollutionTestController::class, 'create'])->name('create');
        Route::post('/', [PollutionTestController::class, 'store'])->name('store');
        Route::get('/report', [PollutionTestController::class, 'report'])->name('report');
        Route::get('/{pollutionTest}', [PollutionTestController::class, 'show'])->name('show');
        Route::delete('/{pollutionTest}', [PollutionTestController::class, 'destroy'])->name('destroy');
    });

    // Analyser management
    Route::prefix('analysers')->name('analysers.')->group(function () {
        Route::get('/', [AnalyserController::class, 'index'])->name('index');
        Route::get('/create', [AnalyserController::class, 'create'])->name('create');
        Route::post('/', [AnalyserController::class, 'store'])->name('store');
        Route::get('/{analyser}/edit', [AnalyserController::class, 'edit'])->name('edit');
        Route::put('/{analyser}', [AnalyserController::class, 'update'])->name('update');
        Route::delete('/{analyser}', [AnalyserController::class, 'destroy'])->name('destroy');
        Route::patch('/{analyser}/toggle-active', [AnalyserController::class, 'toggleActive'])->name('toggle-active');
    });

    // Calibration records
    Route::prefix('calibrations')->name('calibrations.')->group(function () {
        Route::get('/', [CalibrationController::class, 'index'])->name('index');
        Route::get('/create', [CalibrationController::class, 'create'])->name('create');
        Route::post('/', [CalibrationController::class, 'store'])->name('store');
        Route::get('/report', [CalibrationController::class, 'report'])->name('report');
        Route::get('/{calibration}', [CalibrationController::class, 'show'])->name('show');
        Route::delete('/{calibration}', [CalibrationController::class, 'destroy'])->name('destroy');
    });

    // Monitoring Stations
    Route::prefix('monitoring-stations')->name('monitoring-stations.')->group(function () {
        Route::get('/', [MonitoringStationController::class, 'index'])->name('index');
        Route::get('/create', [MonitoringStationController::class, 'create'])->name('create');
        Route::post('/', [MonitoringStationController::class, 'store'])->name('store');
        Route::get('/{monitoringStation}', [MonitoringStationController::class, 'show'])->name('show');
        Route::get('/{monitoringStation}/edit', [MonitoringStationController::class, 'edit'])->name('edit');
        Route::put('/{monitoringStation}', [MonitoringStationController::class, 'update'])->name('update');
        Route::delete('/{monitoringStation}', [MonitoringStationController::class, 'destroy'])->name('destroy');
    });

    // Pollution Records (ambient air quality)
    Route::prefix('pollution-records')->name('pollution-records.')->group(function () {
        Route::get('/', [PollutionRecordController::class, 'index'])->name('index');
        Route::get('/create', [PollutionRecordController::class, 'create'])->name('create');
        Route::post('/', [PollutionRecordController::class, 'store'])->name('store');
        Route::get('/{pollutionRecord}', [PollutionRecordController::class, 'show'])->name('show');
        Route::delete('/{pollutionRecord}', [PollutionRecordController::class, 'destroy'])->name('destroy');
    });

    // Alerts
    Route::prefix('alerts')->name('alerts.')->group(function () {
        Route::get('/', [AlertController::class, 'index'])->name('index');
        Route::get('/create', [AlertController::class, 'create'])->name('create');
        Route::post('/', [AlertController::class, 'store'])->name('store');
        Route::get('/{alert}', [AlertController::class, 'show'])->name('show');
        Route::post('/{alert}/acknowledge', [AlertController::class, 'acknowledge'])->name('acknowledge');
        Route::post('/{alert}/resolve', [AlertController::class, 'resolve'])->name('resolve');
    });

    // Industries
    Route::prefix('industries')->name('industries.')->group(function () {
        Route::get('/', [IndustryController::class, 'index'])->name('index');
        Route::get('/create', [IndustryController::class, 'create'])->name('create');
        Route::post('/', [IndustryController::class, 'store'])->name('store');
        Route::get('/{industry}', [IndustryController::class, 'show'])->name('show');
        Route::get('/{industry}/edit', [IndustryController::class, 'edit'])->name('edit');
        Route::put('/{industry}', [IndustryController::class, 'update'])->name('update');
        Route::delete('/{industry}', [IndustryController::class, 'destroy'])->name('destroy');
    });

    // Inspections
    Route::prefix('inspections')->name('inspections.')->group(function () {
        Route::get('/', [InspectionController::class, 'index'])->name('index');
        Route::get('/create', [InspectionController::class, 'create'])->name('create');
        Route::post('/', [InspectionController::class, 'store'])->name('store');
        Route::get('/{inspection}', [InspectionController::class, 'show'])->name('show');
        Route::get('/{inspection}/edit', [InspectionController::class, 'edit'])->name('edit');
        Route::put('/{inspection}', [InspectionController::class, 'update'])->name('update');
        Route::delete('/{inspection}', [InspectionController::class, 'destroy'])->name('destroy');
    });

    // Center management
    Route::prefix('centers')->name('centers.')->group(function () {
        Route::get('/', [CenterController::class, 'index'])->name('index');
        Route::get('/create', [CenterController::class, 'create'])->name('create');
        Route::post('/', [CenterController::class, 'store'])->name('store');
        Route::get('/{center}/edit', [CenterController::class, 'edit'])->name('edit');
        Route::put('/{center}', [CenterController::class, 'update'])->name('update');
        Route::delete('/{center}', [CenterController::class, 'destroy'])->name('destroy');
        Route::patch('/{center}/toggle-active', [CenterController::class, 'toggleActive'])->name('toggle-active');
    });

});
