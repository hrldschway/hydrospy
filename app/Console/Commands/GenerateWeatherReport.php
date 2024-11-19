<?php

namespace App\Console\Commands;

use App\Enums\IncidentReportStatus;
use App\Enums\ReportType;
use App\Models\IncidentReport;
use App\Models\ReportType as ModelsReportType;
use App\Models\SensorLog;
use Illuminate\Console\Command;

class GenerateWeatherReport extends Command
{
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
            'ss.water_level as water_level_setting',
            'ss.wind_speed_kph as wind_speed_setting',
            'ss.gust_kph as gust_kph_setting',
            'ss.rainfall_mm as rainfall_mm_setting',
            'ss.soil_moisture as soil_moisture_setting',
            'ss.temperature as temperature_setting',
            'ss.humidity as humidity_setting',
            'ss.barometric_pressure as barometric_pressure_setting',
            'ss.sea_level_pressure as sea_level_pressure_setting',
            'ss.vapor_pressure as vapor_pressure_setting',
            'ss.lightning_distance_km as lightning_distance_km_setting',
            'ss.lightning_event_count as lightning_event_count_setting',
            'ss.solar_radiation as solar_radiation_setting',
            'ss.heat_index as heat_index_setting',
        )
        ->join('sensor_settings as ss', 'sensor_logs.sensor_id', 'ss.sensor_id')
        ->where('has_checked', false)
        ->latest()
        ->take(5)
        ->get();


        foreach ($uncheckedSensorLogs as $uncheckedSensorLog) {
            $this->info($uncheckedSensorLog->sensor->code . ' - ' . $uncheckedSensorLog->created_at . ':');
            if ($uncheckedSensorLog->wind_speed_kph > $uncheckedSensorLog->wind_speed_setting) {
                $this->generateWeatherReport('Wind Speed', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->water_level > $uncheckedSensorLog->water_level_setting) {
                $this->generateWeatherReport('Water Level', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->gust_kph > $uncheckedSensorLog->gust_kph_setting) {
                $this->generateWeatherReport('Gust', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->soil_moisture > $uncheckedSensorLog->soil_moisture_setting) {
                $this->generateWeatherReport('Soil Moisture', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->temperature > $uncheckedSensorLog->temperature_setting) {
                $this->generateWeatherReport('Temperature', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->humidity > $uncheckedSensorLog->humidity_setting) {
                $this->generateWeatherReport('Humidity', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->barometric_pressure > $uncheckedSensorLog->barometric_pressure_setting) {
                $this->generateWeatherReport('Barometric Pressure', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->sea_level_pressure > $uncheckedSensorLog->sea_level_pressure_setting) {
                $this->generateWeatherReport('Sea Level Pressure', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->vapor_pressure > $uncheckedSensorLog->vapor_pressure_setting) {
                $this->generateWeatherReport('Vapor Pressure', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->pressure_trend > $uncheckedSensorLog->pressure_trend_setting) {
                $this->generateWeatherReport('Pressure Trend', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->lightning_distance < $uncheckedSensorLog->lightning_distance_setting) {
                $this->generateWeatherReport('Lightning Distance', $uncheckedSensorLog);
            } 

            if ($uncheckedSensorLog->lightning_event_count > $uncheckedSensorLog->lightning_event_count_setting) {
                $this->generateWeatherReport('Lightning Event Count', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->solar_radiation > $uncheckedSensorLog->solar_radiation_setting) {
                $this->generateWeatherReport('Solar Radiation', $uncheckedSensorLog);
            }

            if ($uncheckedSensorLog->heat_index > $uncheckedSensorLog->heat_index_setting) {
                $this->generateWeatherReport('Heat Index', $uncheckedSensorLog);
            }
            $this->newLine();
        }
    }

    public function generateWeatherReport($reportType, $uncheckedSensorLog)
    {
        $sensor = $uncheckedSensorLog->sensor;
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
                                            . formattedNumber($uncheckedSensorLog->humidity) . '% may lead to heat-related illnesses. Stay indoors 
                                            in air-conditioned areas and avoid strenuous activity.';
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
                                            Heat-related illnesses are likely. Stay indoors in air-conditioned areas, 
                                            drink plenty of fluids, and avoid strenuous activity.';
                    break;
    
                case 'Pressure Trend':
                    $incidentReport->details = 'Severe Weather Alert: A rapid drop in atmospheric pressure to '
                                            . formattedNumber($uncheckedSensorLog->pressure_trend) . ' mbars indicates the potential for 
                                            severe weather, including strong winds, heavy rain, and thunderstorms. 
                                            Seek shelter immediately.';
                    break;
    
                case 'Lightning Distance':
                    $incidentReport->details = 'Lightning Alert: Lightning has been detected at a distance of '
                                            . formattedNumber($uncheckedSensorLog->lightning_distance) . ' km. Seek shelter immediately.';
                    break;
    
                case 'Lightning Event Count':
                    $incidentReport->details = 'Severe Thunderstorm Warning: A significant increase in lightning activity has been detected. 
                                            Seek immediate shelter indoors and avoid open areas.';
                    break;
    
                case 'Solar Radiation':
                    $incidentReport->details = 'Extreme UV Alert: Solar radiation levels have reached a dangerous level of '
                                            . formattedNumber($uncheckedSensorLog->solar_radiation) . '. Limit sun exposure, wear protective clothing, and use sunscreen with a high SPF.';
                    break;
    
                case 'Heat Index':
                    $incidentReport->details = 'Heat Emergency: Extreme heat and humidity conditions have created a dangerous heat index of '
                                            . formattedNumber($uncheckedSensorLog->heat_index) . '. Seek immediate shelter in air-conditioned areas, 
                                            drink plenty of fluids, and avoid strenuous activity.';
                    break;
            }
    
            $uncheckedSensorLog->has_checked = true;
            $uncheckedSensorLog->save();
            $incidentReport->save();
    
            $this->info('Weather report generated successfully for ' . $reportType);
        } else {
            $this->info('Weather report has already existing report for ' . $reportType . ' for the last 30 minutes.');
        }
    }
}
