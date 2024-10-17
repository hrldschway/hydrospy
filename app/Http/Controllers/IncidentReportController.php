<?php

namespace App\Http\Controllers;

use App\Enums\IncidentReportStatus;
use App\Models\IncidentReport;
use App\Models\ReportType;
use Barryvdh\Dompdf\Facade as PDF;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class IncidentReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.incident-reports.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(IncidentReport $incidentReport)
    {
        return view('pages.incident-reports.show', compact('incidentReport'));
    }

    public function reportTypes()
    {
        return view('pages.incident-reports.report-types');
    }

    public function getReportTypes(Request $request)
    {
        $reportTypes = ReportType::select('id', 'name as text');

        if ($request->search) {
            $reportTypes = $reportTypes->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $reportTypes->orderBy('name');
        
        $reportTypes = $reportTypes->simplePaginate(5);
        return response()->json([
            'results' => $reportTypes->items(),
            'hasMorePages' => $reportTypes->hasMorePages()
        ]);
    }

    public function fullscreenMap(IncidentReport $incidentReport)
    {
        return view('pages.incident-reports.fullscreen-map', compact('incidentReport'));
    }

    public function incidentReportSummary(Request $request)
    {
        $incidentReports = IncidentReport::when($request->min_date && $request->max_date, function ($query) use ($request) {
                $query->whereBetween('report_at', [$request->min_date, $request->max_date]);
            })
            ->when($request->status, function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->orderByDesc('report_at')->get();

        $dompdf = new Dompdf();
        $dompdf->loadHtml(view('pages.PDF.incident-report-summary', compact('incidentReports')));
        $dompdf->render();
        return $dompdf->stream('file_name.pdf', ['Attachment' => 0, 'Inline' => true]);
    }
}
