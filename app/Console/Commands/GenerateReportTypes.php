<?php

namespace App\Console\Commands;

use App\Models\ReportType;
use Illuminate\Console\Command;

class GenerateReportTypes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report-types:generate';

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
        $existingReportTypes = ReportType::pluck('name')->toArray();

        $newReportTypes = [
            'Water Level',
            'Wind Speed',
            'Gust',
            'Rainfall',
            'Soil Moisture',
            'Temperature',
            'Humidity',
            'Barometric Pressure',
            'Sea Level Pressure',
            'Vapor Pressure',
            'Pressure Trend',
            'Lightning Distance',
            'Lightning Event Count',
            'Solar Radiation',
            'Heat Index'
        ];

        foreach ($newReportTypes as $reportTypeName) {
            if (!in_array($reportTypeName, $existingReportTypes)) {
                $reportType = new ReportType();
                $reportType->name = $reportTypeName;
                $reportType->save();
                $this->info("Created new report type: $reportTypeName\n");
            } else {
                $this->info("Report type '$reportTypeName' already exists.\n");
            }
        }
        
    }
}
