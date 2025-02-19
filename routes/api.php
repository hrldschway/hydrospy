<?php

use App\Actions\SamplePermissionApi;
use App\Actions\SampleRoleApi;
use App\Actions\SampleUserApi;
use App\Http\Controllers\Api\AdvisoryController;
use App\Http\Controllers\Api\AgencyController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EvacuationController;
use App\Http\Controllers\Api\IncidentReportController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PinnedSensorController;
use App\Http\Controllers\Api\SensorController;
use App\Http\Controllers\Api\SensorLogController;
use App\Http\Controllers\Api\TextMessageController;
use App\Http\Controllers\Api\{CourseController, LessonController, CardController, QuizController, QuestionController, OptionController, PublicController, SensorLogDataController};
use App\Http\Controllers\Api\SensorMonitoringController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::name('api.auth.')->prefix('auth')->group(function () {
  Route::post('login', [AuthController::class, 'login'])->name('login');
  Route::post('register', [AuthController::class, 'register'])->name('register');

  Route::group([
    'middleware' => 'auth:sanctum'
  ], function () {
    Route::get('user', [AuthController::class, 'user'])->name('user');

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('profile-photo', [AuthController::class, 'profilePhoto'])->name('profile-photo');
    Route::post('user-address', [AuthController::class, 'userAddress'])->name('userAddress');
  });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
  return $request->user();
});

Route::prefix('v1')->group(function () {
  Route::apiResource('courses', CourseController::class);
  Route::apiResource('lessons', LessonController::class);
  Route::apiResource('cards', CardController::class);
  Route::apiResource('quizzes', QuizController::class);
  Route::apiResource('questions', QuestionController::class);
  Route::apiResource('options', OptionController::class);

  Route::get('/sensors-test/{sensor}', [SensorController::class, 'show'])->name('show');

  Route::name('advisories.')->group(function () {
    Route::get('advisories', [AdvisoryController::class, 'index'])->name('index');
    Route::get('advisories/{advisory}', [AdvisoryController::class, 'show'])->name('show');
  });

  Route::name('sensor-logs.')->group(function () {
    Route::post('sensor-logs', [SensorLogController::class, 'create'])->name('create');
  });

  Route::name('sensor-logs-data.')->group(function () {
    Route::post('aws-v1-sensor-logs-data', [SensorLogDataController::class, 'create'])->name('create');
  });

  Route::name('public.')->group(function () {
    Route::post('public/sensor-data', [PublicController::class, 'sensorData'])->name('sensorData');
  });

  Route::middleware('auth:sanctum')->group(function () {

    Route::name('sensors.')->group(function () {
      Route::get('sensors/search/{code}', [SensorController::class, 'searchByCode'])->name('searchByCode');
      Route::get('sensors/{sensor}/sensor-logs', [SensorController::class, 'sensorLogs'])->name('sensorLogs');
      Route::get('sensors/{sensor}/latest-log', [SensorController::class, 'latestLog'])->name('latestLog');

      Route::post('sensors/{sensor}/subscribe', [SensorController::class, 'subscribeToSensor'])->name('subscribeToSensor');
      Route::post('sensors/{sensor}/unsubscribe', [SensorController::class, 'unsubscribeFromSensor'])->name('unsubscribeFromSensor');
    });

    Route::name('sensor-monitoring.')->group(function () {
      Route::get('sensor-monitoring/list', [SensorMonitoringController::class, 'index'])->name('index');
      Route::get('sensor-monitoring/{sensor}/latest', [SensorMonitoringController::class, 'latest'])->name('latest');
    });

    Route::name('notifications.')->group(function () {
      Route::get('notifications', [NotificationController::class, 'index'])->name('index');
      Route::get('notifications/{notification}/send', [NotificationController::class, 'sendPushNotification'])->name('sendPushNotification');

      Route::post('notifications/store-expo-push-token', [NotificationController::class, 'storeExpoPushToken'])->name('storeExpoPushToken');
      Route::post('notifications/{notification}/telegram/send', [NotificationController::class, 'sendTelegramNotification'])->name('sendTelegramNotification');
    });

    Route::name('incident-reports.')->group(function () {
      Route::get('incident-reports', [IncidentReportController::class, 'index'])->name('index');
      Route::get('incident-reports/{incidentReport}', [IncidentReportController::class, 'show'])->name('show');
      Route::get('incident-reports/{incidentReport}/comments', [IncidentReportController::class, 'comments'])->name('comments');

      Route::post('incident-reports/create', [IncidentReportController::class, 'create'])->name('create');
      Route::post('incident-reports/{incidentReport}/comments', [IncidentReportController::class, 'storeComment'])->name('storeComment');
      Route::post('incident-reports/{incidentReport}/attach-files', [IncidentReportController::class, 'attachUploadcareFiles'])->name('attachUploadcareFiles');
    });

    Route::name('agencies.')->group(function () {
      Route::get('agencies', [AgencyController::class, 'index'])->name('index');
      Route::get('agencies/types', [AgencyController::class, 'agencyTypes'])->name('agencyTypes');
      Route::get('agencies/{agency}', [AgencyController::class, 'show'])->name('show');

      Route::post('agencies', [AgencyController::class, 'store'])->name('store');

      Route::put('agencies/{agency}', [AgencyController::class, 'update'])->name('update');

      Route::delete('agencies/{agency}', [AgencyController::class, 'destroy'])->name('destroy');
    });

    Route::name('evacuations.')->group(function () {
      Route::get('evacuations', [EvacuationController::class, 'index'])->name('index');
      Route::get('evacuations/{evacuation}', [EvacuationController::class, 'show'])->name('show');

      Route::post('evacuations', [EvacuationController::class, 'store'])->name('store');

      Route::put('evacuations/{evacuation}', [EvacuationController::class, 'update'])->name('update');

      Route::delete('evacuations/{evacuation}', [EvacuationController::class, 'destroy'])->name('destroy');
    });

    Route::name('pinned-sensors.')->group(function () {
      Route::get('pinned-sensors', [PinnedSensorController::class, 'index'])->name('index');
      Route::get('pinned-sensors/locations', [PinnedSensorController::class, 'getPinnedSensorLocations'])->name('getPinnedSensorLocations');

      Route::post('pinned-sensors/pin', [PinnedSensorController::class, 'pinSensor']);

      Route::delete('pinned-sensors/unpin', [PinnedSensorController::class, 'unpinSensor'])->name('unpinSensor');
    });

    Route::name('users.')->group(function () {
      Route::get('subscribe-to-telegram', [AuthController::class, 'generateTelegramLink'])->name('generateTelegramLink');

      Route::post('subscribe-to-addresses', [AuthController::class, 'subscribeToAddresses'])->name('subscribeToAddresses');

      Route::delete('unsubscribe-from-address', [AuthController::class, 'unsubscribeFromAddress'])->name('unsubscribeFromAddress');
    });
  });

  Route::name('text-messages.')->group(function () {
    Route::post('text-messages/sync-messages', [TextMessageController::class, 'syncMessages']);
  });

  Route::get('/users', function (Request $request) {
    return app(SampleUserApi::class)->datatableList($request);
  });

  Route::post('/users-list', function (Request $request) {
    return app(SampleUserApi::class)->datatableList($request);
  });

  Route::post('/users', function (Request $request) {
    return app(SampleUserApi::class)->create($request);
  });

  Route::get('/users/{id}', function ($id) {
    return app(SampleUserApi::class)->get($id);
  });

  Route::put('/users/{id}', function ($id, Request $request) {
    return app(SampleUserApi::class)->update($id, $request);
  });

  Route::delete('/users/{id}', function ($id) {
    return app(SampleUserApi::class)->delete($id);
  });


  Route::get('/roles', function (Request $request) {
    return app(SampleRoleApi::class)->datatableList($request);
  });

  Route::post('/roles-list', function (Request $request) {
    return app(SampleRoleApi::class)->datatableList($request);
  });

  Route::post('/roles', function (Request $request) {
    return app(SampleRoleApi::class)->create($request);
  });

  Route::get('/roles/{id}', function ($id) {
    return app(SampleRoleApi::class)->get($id);
  });

  Route::put('/roles/{id}', function ($id, Request $request) {
    return app(SampleRoleApi::class)->update($id, $request);
  });

  Route::delete('/roles/{id}', function ($id) {
    return app(SampleRoleApi::class)->delete($id);
  });

  Route::post('/roles/{id}/users', function (Request $request, $id) {
    $request->merge(['id' => $id]);
    return app(SampleRoleApi::class)->usersDatatableList($request);
  });

  Route::delete('/roles/{id}/users/{user_id}', function ($id, $user_id) {
    return app(SampleRoleApi::class)->deleteUser($id, $user_id);
  });



  Route::get('/permissions', function (Request $request) {
    return app(SamplePermissionApi::class)->datatableList($request);
  });

  Route::post('/permissions-list', function (Request $request) {
    return app(SamplePermissionApi::class)->datatableList($request);
  });

  Route::post('/permissions', function (Request $request) {
    return app(SamplePermissionApi::class)->create($request);
  });

  Route::get('/permissions/{id}', function ($id) {
    return app(SamplePermissionApi::class)->get($id);
  });

  Route::put('/permissions/{id}', function ($id, Request $request) {
    return app(SamplePermissionApi::class)->update($id, $request);
  });

  Route::delete('/permissions/{id}', function ($id) {
    return app(SamplePermissionApi::class)->delete($id);
  });
});
