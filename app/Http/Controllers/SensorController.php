<?php

namespace App\Http\Controllers;

use App\DataTables\SensorLogDataTable;
use App\Enums\SensorTypeEnum;
use App\Models\DummySensorLog;
use App\Models\Sensor;
use App\Models\SensorLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Exception;

class SensorController extends Controller
{
    public function index()
    {
        return view('pages.sensors.index');
    }

    public function show(SensorLogDataTable $dataTable, Sensor $sensor)
    {
        return $dataTable->render('pages.sensors.show', compact('sensor'));
    }

    public function select(Request $request)
    {
        $sensors = Sensor::select('id', 'code as text');

        if ($request->search) {
        $sensors = $sensors->where('code', 'LIKE', '%' . $request->search . '%');
        }

        if ($exceptAttachedFrom = "App\\Models\\{$request->exceptAttachedFromModel}"::find($request->exceptAttachedFrom)) {
        $sensors = $sensors->whereNotIn('id', $exceptAttachedFrom->sensors()->select('sensors.id')->pluck('id'));
        }

        $sensors = $sensors->simplePaginate(5);

        return response()->json([
        'results' => $sensors->items(),
        'hasMorePages' => $sensors->hasMorePages()
        ]);
    }

    public function download(Sensor $sensor, Request $request) 
    {
        $start = $request->start;
        $end = $request->end;

        $sensorLogs = SensorLog::whereHas('sensor', function ($query) use ($sensor) {
            $query->where('id', $sensor->id)
                ->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION);
        })
        ->whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59'])
        ->orderByDesc('created_at')->get();

        $dummySensorLog = DummySensorLog::whereHas('sensor', function ($query) use ($sensor) {
            $query->where('id', $sensor->id)
                ->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION);
        })->orderByDesc('created_at')->first();

        $headers = [
            'Code', 
            'Address',
            'Log At',
            'Rainfall (mm)',
            'Precipitation (%)',
            'Wind Direction (degrees)',
            'Wind Speed (kph)',
            'Wind Gust (kph)',
            'Temperature (degrees Celcius)',
            'Humidity (%)',
            'Heat Index (degrees Celcius)',
            'Solar Radiation (W/m2)',
            'Soil Moisture (%)',
            'Barometric Pressure (hPa)',
            'Sea Level Pressure (hPa)',
            'Vapor Pressure (hPa)',
            'Lightning Distance (km)',
            'Lightning Event Count'
        ];
        $data = [];

        foreach ($sensorLogs as $sensorLog) {
            $data[] = [
                $sensorLog->sensor->code,
                $sensorLog->sensor->address,
                Carbon::parse($sensorLog->created_at)->format('F j, Y h:i:s a'),
                formattedNumber($sensorLog->rainfall_mm),
                formattedNumber($sensorLog->precipitation_percentage),
                formattedNumber($sensorLog->wind_direction_degrees),
                formattedNumber($sensorLog->wind_speed_kph),
                formattedNumber($sensorLog->gust_kph),
                $sensorLog->temperature ? formattedNumber($sensorLog->temperature) : formattedNumber($dummySensorLog->temperature),
                $sensorLog->humidity ? formattedNumber($sensorLog->humidity) : formattedNumber($dummySensorLog->humidity),
                $sensorLog->heat_index ? formattedNumber($sensorLog->heat_index) : formattedNumber($dummySensorLog->heat_index),
                formattedNumber($sensorLog->solar_radiation),
                formattedNumber($sensorLog->soil_moisture),
                $sensorLog->barometric_pressure ? formattedNumber($sensorLog->barometric_pressure) : formattedNumber($dummySensorLog->barometric_pressure),
                $sensorLog->sea_level_pressure ? formattedNumber($sensorLog->sea_level_pressure) : formattedNumber($dummySensorLog->sea_level_pressure),
                $sensorLog->vapor_pressure ? formattedNumber($sensorLog->vapor_pressure) : formattedNumber($dummySensorLog->vapor_pressure),
                formattedNumber($sensorLog->lightning_distance_km),
                formattedNumber($sensorLog->lightning_event_count)
            ];
        }
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $sensor->code . '-logs' . '-from-' . strtoupper(Carbon::parse($start)->format('M-d-Y')) . '-to-' . strtoupper(Carbon::parse($end)->format('M-d-Y')) . '.csv' . '";');

        $maxColumnWidths = [];
        foreach ($headers as $header) {
            $maxColumnWidths[$header] = strlen($header);
        }
    
        foreach ($data as $row) {
            foreach ($row as $key => $value) {
                $maxColumnWidths[$headers[$key]] = max($maxColumnWidths[$headers[$key]], strlen($value));
            }
        }

        try {

            $output = fopen('php://output', 'w');
            if (!$output) {
                throw new Exception("Error opening output stream.");
            }
            
            $formattedHeader = [];
            foreach ($headers as $key => $header) {
                $formattedHeader[] = str_pad($header, $maxColumnWidths[$header]);
            }
            fputcsv($output, $formattedHeader);
            
            foreach ($data as $row) {
                $formattedRow = [];
                foreach ($row as $key => $value) {
                    $formattedRow[] = str_pad($value, $maxColumnWidths[$headers[$key]]);
                }
                fputcsv($output, $formattedRow);
            }
            
            fclose($output);
        } catch (Exception $e) {
            echo "Error exporting data: " . $e->getMessage();
        }
    }
}
