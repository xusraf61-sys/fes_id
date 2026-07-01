<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Get compiled attendance report metrics and grid records.
     */
    public function index(Request $request): JsonResponse
    {
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());

        $reportData = $this->reportService->getReportData($startDate, $endDate);

        return response()->json([
            'success' => true,
            'data' => $reportData
        ]);
    }

    /**
     * Download the range attendance records as a spreadsheet-compatible CSV file.
     */
    public function export(Request $request): Response
    {
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());

        $reportData = $this->reportService->getReportData($startDate, $endDate);
        $csvContent = $this->reportService->exportToCsv($reportData['records']);

        $filename = "davomat_hisoboti_{$startDate}_to_{$endDate}.csv";

        return response($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ]);
    }
}
