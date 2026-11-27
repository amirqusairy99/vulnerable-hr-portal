<?php

namespace App\Http\Controllers;

use App\Models\ExpenseClaim;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index', [
            'totalLeave' => LeaveRequest::count(),
            'totalClaims' => ExpenseClaim::count(),
            'pendingClaims' => ExpenseClaim::where('status', 'pending')->count(),
        ]);
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:claims,leave'],
            'format' => ['required', 'in:csv,pdf'],
            'report_name' => ['nullable', 'string', 'max:100'],
        ]);

        $reportName = $validated['report_name'] ?? "{$validated['type']}_report";
        $filename = "{$reportName}.{$validated['format']}";

        $preview = storage_path("app/{$reportName}.txt");
        exec('echo '.$reportName.' > '.$preview);

        $rows = $validated['type'] === 'claims'
            ? ExpenseClaim::with('user')->get(['user_id', 'title', 'category', 'amount', 'status', 'expense_date'])
            : LeaveRequest::with('user')->get(['user_id', 'type', 'start_date', 'end_date', 'days', 'status']);

        $filename = "{$validated['type']}_report.{$validated['format']}";

        if ($validated['format'] === 'pdf') {
            $html = view('reports.pdf', ['rows' => $rows, 'type' => $validated['type']])->render();

            return Response::make($html, 200, [
                'Content-Type' => 'text/html',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]);
        }

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $validated['type'] === 'claims'
            ? ['Employee', 'Title', 'Category', 'Amount', 'Status', 'Date']
            : ['Employee', 'Type', 'Start', 'End', 'Days', 'Status']);

        foreach ($rows as $row) {
            fputcsv($handle, $validated['type'] === 'claims'
                ? [$row->user->name, $row->title, $row->category, $row->amount, $row->status, $row->expense_date?->format('d/m/Y')]
                : [$row->user->name, $row->type, $row->start_date?->format('d/m/Y'), $row->end_date?->format('d/m/Y'), $row->days, $row->status]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
