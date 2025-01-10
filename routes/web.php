<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdvisoryController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\Apps\PermissionManagementController;
use App\Http\Controllers\Apps\RoleManagementController;
use App\Http\Controllers\Apps\UserManagementController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvacuationController;
use App\Http\Controllers\IncidentReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\SensorGroupController;
use App\Http\Controllers\TextMessageController;
use App\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth'])->group(function () {

  Route::get('/', [DashboardController::class, 'index'])->name('index');

  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('/map-fullscreen', [DashboardController::class, 'mapFullscreen'])->name('mapFullscreen');
  Route::get('/fullscreen-map/{modelType}/{modelId}', [DashboardController::class, 'fullscreenMap'])->name('fullscreenMap');

  Route::name('notifications.')->group(function () {
    Route::get('notifications', [NotificationController::class, 'index'])->name('index');
    Route::get('notifications/{notification}', [NotificationController::class, 'show'])->name('show');
  });

  Route::name('sensorGroups.')->group(function () {
    Route::get('sensor-groups', [SensorGroupController::class, 'index'])->name('index');
    Route::get('sensor-groups/{sensorGroup}', [SensorGroupController::class, 'show'])->name('show');
    Route::get('sensor-groups/{sensorGroup}/dashboard', [SensorGroupController::class, 'dashboard'])->name('dashboard');
    Route::get('sensor-groups/{sensorGroup}/fullscreen-map', [SensorGroupController::class, 'fullscreenMap'])->name('fullscreenMap');
  });

  Route::name('sensors.')->group(function () {
    Route::get('sensors', [SensorController::class, 'index'])->name('index');

    Route::get('sensors/select', [SensorController::class, 'select'])->name('select');
    Route::get('sensors/{sensor}', [SensorController::class, 'show'])->name('show');
    Route::get('sensors/{sensor}/sensor-logs-download', [SensorController::class, 'download'])->name('download');
  });

  Route::name('text-messages.')->group(function () {
    Route::get('text-messages', [TextMessageController::class, 'index'])->name('index');
    Route::get('text-messages/{textMessage}', [TextMessageController::class, 'show'])->name('show');
  });

  Route::name('advisories.')->group(function () {
    Route::get('advisories', [AdvisoryController::class, 'index'])->name('index');
    Route::get('advisories/{advisory}', [AdvisoryController::class, 'show'])->name('show');
  });

  Route::name('agencies.')->group(function () {
    Route::get('agencies', [AgencyController::class, 'index'])->name('index');
    Route::get('agencies/{agency}', [AgencyController::class, 'show'])->name('show');
  });

  Route::name('evacuations.')->group(function () {
    Route::get('evacuations', [EvacuationController::class, 'index'])->name('index');
    Route::get('evacuations/{evacuation}', [EvacuationController::class, 'show'])->name('show');
  });

  Route::name('incident-reports.')->group(function () {
    Route::get('incident-reports', [IncidentReportController::class, 'index'])->name('index');
    Route::get('incident-reports/summary', [IncidentReportController::class, 'incidentReportSummary'])->name('incidentReportSummary');
    Route::get('incident-reports/report-types', [IncidentReportController::class, 'reportTypes'])->name('reportTypes');
    Route::get('incident-reports/report-types-select', [IncidentReportController::class, 'getReportTypes'])->name('getReportTypes');
    Route::get('incident-reports/{incidentReport}', [IncidentReportController::class, 'show'])->name('show');
  });

  Route::name('roles.')->group(function () {
    Route::get('roles/select', [RoleManagementController::class, 'select'])->name('select');
  });

  Route::name('trainings.')->group(function () {
    Route::get('trainings/categories', [TrainingController::class, 'categories'])->name('categories');
    Route::get('trainings/categories-list', [TrainingController::class, 'getCategories'])->name('getCategories');
    Route::get('trainings/courses', [TrainingController::class, 'courses'])->name('courses');
    Route::get('trainings/cards/{card}', [TrainingController::class, 'cardDetails'])->name('cardDetails');
    Route::get('trainings/lessons/{lesson}', [TrainingController::class, 'lessonDetails'])->name('lessonDetails');
    Route::get('trainings/courses/{course}', [TrainingController::class, 'courseDetails'])->name('courseDetails');
  });

  Route::name('users.')->group(function () {
    Route::get('users/select', [UserManagementController::class, 'select'])->name('select');
  });
  Route::resource('users', UserManagementController::class);

  Route::name('user-management.')->group(function () {
    Route::resource('/user-management/users', UserManagementController::class);
    Route::resource('/user-management/roles', RoleManagementController::class);
    Route::resource('/user-management/permissions', PermissionManagementController::class);
  });
});

Route::name('public.')->group(function () {
  Route::get('privacy', [PublicController::class, 'privacyPolicy'])->name('privacy');
  Route::get('hydrospy-app/register', [PublicController::class, 'registerAppUser'])->name('registerAppUser');

  Route::name('provinces.')->group(function () {
    Route::get('addresses/provinces', [AddressController::class, 'getProvinces'])->name('index');
  });

  Route::name('cities.')->group(function () {
    Route::get('addresses/cities', [AddressController::class, 'getMunicipalities'])->name('index');
  });

  Route::name('barangays.')->group(function () {
    Route::get('addresses/barangays', [AddressController::class, 'getBarangays'])->name('index');
  });
});

Route::get('/error', function () {
  abort(500);
});

Route::get('/auth/redirect/{provider}', [SocialiteController::class, 'redirect']);

require __DIR__ . '/auth.php';
