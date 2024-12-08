<?php

namespace App\Console\Commands;

use App\Enums\IncidentReportStatus;
use App\Enums\ReportType;
use App\Jobs\SendTelegramMessage;
use App\Models\IncidentReport;
use App\Models\Notification;
use App\Models\ReportType as ModelsReportType;
use App\Models\Sensor;
use App\Models\SensorLog;
use App\Traits\SendNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateWeatherReport extends Command
{
  use SendNotification;

  const REPORT_TYPES = [
    'Wind Speed',
    'Water Level',
    'Gust',
    'Soil Moisture',
    'Temperature',
    'Humidity',
    'Barometric Pressure',
    'Sea Level Pressure',
    'Vapor Pressure',
    'Altitude',
    'Lightning Distance',
    'Lightning Event Count',
    'Solar Radiation',
    'Heat Index',
  ];

  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'weather-report:generate';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Command description';

  /**
   * Execute the console command.
   */
  public function handle()
  {
    $uncheckedSensorLogs = SensorLog::select(
      'sensor_logs.*',
      'sensor_logs.wind_speed_kph as wind_speed',
      'sensor_logs.gust_kph as gust',
      'sensor_logs.rainfall_mm as rainfall',
      'sensor_logs.lightning_distance_km as lightning_distance',
      'ss.water_level as water_level_setting',
      'ss.wind_speed_kph as wind_speed_setting',
      'ss.gust_kph as gust_setting',
      'ss.rainfall_mm as rainfall_setting',
      'ss.soil_moisture as soil_moisture_setting',
      'ss.temperature as temperature_setting',
      'ss.humidity as humidity_setting',
      'ss.barometric_pressure as barometric_pressure_setting',
      'ss.sea_level_pressure as sea_level_pressure_setting',
      'ss.vapor_pressure as vapor_pressure_setting',
      'ss.lightning_distance_km as lightning_distance_setting',
      'ss.lightning_event_count as lightning_event_count_setting',
      'ss.solar_radiation as solar_radiation_setting',
      'ss.heat_index as heat_index_setting',
    )
      ->join('sensor_settings as ss', 'sensor_logs.sensor_id', 'ss.sensor_id')
      ->where('has_checked', false)
      ->latest()
      ->take(5)
      ->get();

    if ($uncheckedSensorLogs->isEmpty()) {
      $this->info('No unchecked sensor logs found.');
      return;
    }

    $this->info('Generating weather report...');

    foreach ($uncheckedSensorLogs as $uncheckedSensorLog) {
      $this->info('Processing ' . $uncheckedSensorLog->sensor->code . ' for date of ' . $uncheckedSensorLog->log_at->format('Y-m-d H:i:s'));
      foreach (self::REPORT_TYPES as $reportType) {
        $this->checkAndGenerateReport($reportType, $uncheckedSensorLog);
      }
      $this->info('Completed processing ' . $uncheckedSensorLog->sensor->code . '.');
    }

    $this->info('Weather report generated successfully.');
  }

  private function checkAndGenerateReport($reportType, $uncheckedSensorLog)
  {
    $settingField = strtolower(str_replace(' ', '_', $reportType)) . '_setting';
    $valueField = strtolower(str_replace(' ', '_', $reportType));

    if (!is_null($uncheckedSensorLog->$settingField) && ($uncheckedSensorLog->$valueField > $uncheckedSensorLog->$settingField)) {
      $this->generateWeatherReport($reportType, $uncheckedSensorLog);
    }

    $uncheckedSensorLog->has_checked = true;
    $uncheckedSensorLog->save();
  }

  public function generateWeatherReport($reportType, $uncheckedSensorLog)
  {
    $sensor = $uncheckedSensorLog->sensor;

    if ($sensor->latitude == null || $sensor->longitude == null) {
      $this->error('Sensor ' . $sensor->code . ' has no latitude or longitude.  Skipping...');
      return;
    }

    $reportTypeId = ModelsReportType::where('name', $reportType)->first()->id;
    $existingReport = IncidentReport::where('sensor_id', $sensor->id)
      ->where('report_type_id', $reportTypeId)
      ->where('report_at', '>=', now()->subMinutes(30))
      ->first();

    if (!$existingReport) {
      $incidentReport = new IncidentReport();
      $incidentReport->sensor_id = $sensor->id;
      $incidentReport->report_type_id = $reportTypeId;
      $incidentReport->report_type = ReportType::WEATHER_REPORT;
      $incidentReport->status = IncidentReportStatus::ACCEPTED;
      $incidentReport->latitude = $sensor->latitude;
      $incidentReport->longitude = $sensor->longitude;
      $incidentReport->street = $sensor->street;
      $incidentReport->barangay_id = $sensor->barangay_id;
      $incidentReport->city_id = $sensor->city_id;
      $incidentReport->province_id = $sensor->province_id;
      $incidentReport->report_at = $uncheckedSensorLog->created_at;

      switch ($reportType) {
        case 'Wind Speed':
          $incidentReport->details = 'High Wind Warning: Wind speed reaching '
            . formattedNumber($uncheckedSensorLog->wind_speed_kph) . ' kph have been reported. Seek shelter immediately.';
          break;

        case 'Gust':
          $incidentReport->details = 'High Wind Warning: Wind gust reaching '
            . formattedNumber($uncheckedSensorLog->gust_kph) . ' kph have been reported. Seek shelter immediately.';
          break;

        case 'Water Level':
          $incidentReport->details = 'High Water Level Warning: Water level reaching level of '
            . formattedNumber($uncheckedSensorLog->water_level) . ' have been reported. Seek shelter immediately.';
          break;

        case 'Rainfall':
          $incidentReport->details = 'Heavy Rainfall Warning: Rainfall reaching '
            . formattedNumber($uncheckedSensorLog->rainfall_mm) . ' mm have been reported. Seek shelter immediately.';
          break;

        case 'Soil Moisture':
          $incidentReport->details = 'Emergency Alert: High Landslide Risk Soil moisture levels have reached a dangerous '
            . formattedNumber($uncheckedSensorLog->soil_moisture) . '. Please seek shelter immediately.';
          break;

        case 'Temperature':
          $incidentReport->details = 'Extreme Heat Warning: Dangerous heat conditions with temperatures reaching '
            . formattedNumber($uncheckedSensorLog->temperature) . ' °C. Stay indoors in air-conditioned areas,
            drink plenty of fluids, and avoid strenuous activity.';
          break;

        case 'Humidity':
          $incidentReport->details = 'High Humidity Alert: Dangerous humidity levels of '
            . formattedNumber($uncheckedSensorLog->humidity) . '% may lead to heat-related illnesses. 
            Stay indoors in air-conditioned areas and avoid strenuous activity.';
          break;

        case 'Barometric Pressure':
          $incidentReport->details = 'Rapid Pressure Drop Warning: A significant drop in barometric pressure to '
            . formattedNumber($uncheckedSensorLog->barometric_pressure) . ' mbars may indicate incoming 
            severe weather. Please monitor weather updates and be prepared for potential storms.';
          break;

        case 'Sea Level Pressure':
          $incidentReport->details = 'Severe Weather Alert: Sea level pressure has reached '
            . formattedNumber($uncheckedSensorLog->sea_level_pressure) . ' mbars, indicating the potential for 
            severe weather. Seek shelter immediately.';
          break;

        case 'Vapor Pressure':
          $incidentReport->details = 'Extreme Humidity Alert: Vapor pressure has reached '
            . formattedNumber($uncheckedSensorLog->vapor_pressure) . ', creating extremely humid conditions. 
              Heat-related illnesses are likely. Stay indoors in air-conditioned areas, drink plenty of fluids, 
              and avoid strenuous activity.';
          break;

        case 'Altitude':
          $incidentReport->details = 'Severe Weather Alert: A rapid drop in atmospheric pressure to '
            . formattedNumber($uncheckedSensorLog->altitude) . ' mbars indicates the potential for 
              severe weather, including strong winds, heavy rain, and thunderstorms. Seek shelter immediately.';
          break;

        case 'Lightning Distance':
          $incidentReport->details = 'Lightning Alert: Lightning has been detected at a distance of '
            . formattedNumber($uncheckedSensorLog->lightning_distance) . ' km. Seek shelter immediately.';
          break;

        case 'Lightning Event Count':
          $incidentReport->details = 'Severe Thunderstorm Warning: A significant increase in lightning activity 
            has been detected. Seek immediate shelter indoors and avoid open areas.';
          break;

        case 'Solar Radiation':
          $incidentReport->details = 'Extreme UV Alert: Solar radiation levels have reached a dangerous level of '
            . formattedNumber($uncheckedSensorLog->solar_radiation) . '. Limit sun exposure, wear protective 
            clothing, and use sunscreen with a high SPF.';
          break;

        case 'Heat Index':
          $incidentReport->details = 'Heat Emergency: Extreme heat and humidity conditions have created a dangerous 
            heat index of ' . formattedNumber($uncheckedSensorLog->heat_index) . '. Seek immediate shelter in 
            air-conditioned areas, drink plenty of fluids, and avoid strenuous activity.';
          break;
      }
      $incidentReport->save();
      $this->generateWeatherReportNotification($sensor, $reportType, $incidentReport->details);

      $this->info('Weather report generated successfully for ' . Str::lower($reportType) . '.');
    } else {
      $this->info('Weather report has already existing report for ' . $reportType . ' for the last 30 minutes.');
    }
  }

  public function generateWeatherReportNotification(Sensor $sensor, $notificationTitle, $notificationMessage)
  {
    $notification = new Notification();
    $notification->fill([
      'title' => $notificationTitle,
      'message' => $notificationMessage,
      'url' => '',
      'province_id' => $sensor->province_id,
      'city_id' => $sensor->city_id,
      'barangay_id' => $sensor->barangay_id,
      'latitude' => $sensor->latitude,
      'longitude' => $sensor->longitude,
    ]);
    $notification->save();

    $notification->data = json_encode([
      'id' => $notification->id,
      'url' => 'notifications/' . $notification->id
    ]);
    $notification->save();

    $notification->sensors()->attach($sensor);

    $this->sendNotification($notification);

    SendTelegramMessage::dispatch($notification);
  }
}
