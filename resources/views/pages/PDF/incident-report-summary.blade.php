<!DOCTYPE html>
<html>

<head>
    <title>
        INCIDENT REPORT SUMMARY
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <style>
        body {
            width: 100%;
            height: 100%;
            font-family: sans-serif !important;
            box-sizing: border-box;
        }   
        
        table,
        td,
        th {
            border: 1px solid #000 !important;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th {
            font-weight: normal;
            font-size: 14px;
            font-weight: bold;
            padding: 3.7px;
        }

        td {
            font-weight: normal;
            font-size: 13px;
            padding: 3.7px;
        }

        .text-white {
            color: white;
        }

        .w-100 {
            width: 100%;
        }

        .m-0 {
            margin: 0 !important;
        }

        .mb-5 {
            margin-bottom: 8px !important;
        }

        .p-0 {
            padding: 0 !important;
        }

        .border {
            border: 1px solid #000;
        }

        .no-border {
            border: 0 !important;
        }

        .border-t {
            border-top: 1px solid #000;
        }

        .border-b {
            border-bottom: 1px solid #000;
        }

        .border-l {
            border-left: 1px solid #000;
        }

        .border-r {
            border-right: 1px solid #000;
        }

        .text-center {
            text-align: center !important;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }
        
        .title {
            font-size: 20px;
            font-weight: bold;
        }

    </style>
</head>
<body>
    <div class="w-100 text-center mb-5">
        <span class="w-100 title">SITUATIONAL REPORT SUMMARY</span><br/>
        @if($minDate && $maxDate)
            <span>Date Period: {{ date('F j, Y', strtotime($minDate)) }} - {{ date('F j, Y', strtotime($maxDate)) }}</span>
        @endif
    </div>
    <table class="w-100 m-0 p-0">
        <thead>
            <th class="text-left">
                REPORTED BY
            </th>
            <th class="text-left">
                STATUS
            </th>
            <th class="text-left">
                TYPE
            </th>
            <th class="text-right">
                REPORTED AT
            </th>
        </thead>
        <tbody>
            @if ($incidentReports->isNotEmpty())
                @foreach ($incidentReports as $incidentReport)
                    <tr>
                        <td class="text-left">
                            @if ($incidentReport->report_type == App\Enums\ReportType::WEATHER_REPORT)
                                {{ $incidentReport->sensor->code }}
                            @else
                                {{ $incidentReport->user->name }}
                            @endif
                        </td>
                        <td class="text-left">
                            {{ $incidentReport->status }}
                        </td>
                        <td class="text-left">
                            @if($incidentReport->reportType)
                                {{ $incidentReport->reportType->name }}
                            @else
                                No data
                            @endif
                        </td>
                        <td class="text-right">
                            {{ date('F j, Y h:i:s A', strtotime($incidentReport->report_at)) }}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td>No data</td>
                    <td>No data</td>
                    <td>No data</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>