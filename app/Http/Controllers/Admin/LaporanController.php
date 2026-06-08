<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manuscript;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'month');
        
        // Get date range based on period
        $now = Carbon::now();
        $startDate = match($period) {
            'week' => $now->copy()->startOfWeek(),
            'month' => $now->copy()->startOfMonth(),
            'quarter' => $now->copy()->startOfQuarter(),
            'year' => $now->copy()->startOfYear(),
            default => $now->copy()->startOfMonth(),
        };
        
        // Manuscript Statistics
        $manuscriptStats = [
            'total' => Manuscript::count(),
            'submitted' => Manuscript::where('status', 'submitted')->count(),
            'under_review' => Manuscript::where('status', 'under_review')->count(),
            'revision_required' => Manuscript::where('status', 'revision_required')->count(),
            'approved' => Manuscript::where('status', 'approved')->count(),
            'rejected' => Manuscript::where('status', 'rejected')->count(),
            'published' => Manuscript::where('status', 'published')->count(),
        ];
        
        // User Statistics
        $userStats = [
            'total' => User::count(),
            'authors' => User::where('role', 'Author')->count(),
            'editors' => User::where('role', 'Editor')->count(),
            'admins' => User::where('role', 'Admin')->count(),
            'new_this_period' => User::where('created_at', '>=', $startDate)->count(),
        ];
        
        // Category Distribution
        $categoryDistribution = Category::withCount('manuscripts')
            ->orderBy('manuscripts_count', 'desc')
            ->get();
        
        // Monthly Submissions (last 12 months)
        $monthlySubmissions = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $monthlySubmissions[] = [
                'month' => $month->format('M'),
                'count' => Manuscript::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        }
        
        // Recent Activity
        $recentSubmissions = Manuscript::with(['author', 'category'])
            ->where('created_at', '>=', $startDate)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.reports.index', compact(
            'manuscriptStats',
            'userStats',
            'categoryDistribution',
            'monthlySubmissions',
            'recentSubmissions',
            'period',
            'startDate'
        ));
    }
    
    public function export(Request $request)
    {
        $period = $request->get('period', 'month');
        $format = $request->get('format', 'pdf');
        
        // Get date range based on period
        $now = Carbon::now();
        $startDate = match($period) {
            'week' => $now->copy()->startOfWeek(),
            'month' => $now->copy()->startOfMonth(),
            'quarter' => $now->copy()->startOfQuarter(),
            'year' => $now->copy()->startOfYear(),
            default => $now->copy()->startOfMonth(),
        };
        
        // Manuscript Statistics
        $manuscriptStats = [
            'total' => Manuscript::count(),
            'submitted' => Manuscript::where('status', 'submitted')->count(),
            'under_review' => Manuscript::where('status', 'under_review')->count(),
            'revision_required' => Manuscript::where('status', 'revision_required')->count(),
            'approved' => Manuscript::where('status', 'approved')->count(),
            'rejected' => Manuscript::where('status', 'rejected')->count(),
            'published' => Manuscript::where('status', 'published')->count(),
        ];
        
        // User Statistics
        $userStats = [
            'total' => User::count(),
            'authors' => User::where('role', 'Author')->count(),
            'editors' => User::where('role', 'Editor')->count(),
            'admins' => User::where('role', 'Admin')->count(),
            'new_this_period' => User::where('created_at', '>=', $startDate)->count(),
        ];
        
        // Category Distribution
        $categoryDistribution = Category::withCount('manuscripts')
            ->orderBy('manuscripts_count', 'desc')
            ->get();
        
        // Monthly Submissions (last 12 months)
        $monthlySubmissions = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $monthlySubmissions[] = [
                'month' => $month->format('M Y'),
                'count' => Manuscript::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        }
        
        // Recent Submissions
        $recentSubmissions = Manuscript::with(['author', 'category'])
            ->where('created_at', '>=', $startDate)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        $data = [
            'manuscriptStats' => $manuscriptStats,
            'userStats' => $userStats,
            'categoryDistribution' => $categoryDistribution,
            'monthlySubmissions' => $monthlySubmissions,
            'recentSubmissions' => $recentSubmissions,
            'period' => $period,
            'startDate' => $startDate,
            'generatedAt' => Carbon::now(),
        ];
        
        if ($format === 'pdf') {
            $pdf = \PDF::loadView('admin.reports.export-pdf', $data);
            $pdf->setPaper('A4', 'portrait');
            $filename = 'laporan_' . $period . '_' . Carbon::now()->format('Ymd_His') . '.pdf';
            return $pdf->download($filename);
        }
        
        // CSV Export
        $csvContent = $this->generateCsvContent($manuscriptStats, $userStats, $recentSubmissions, $period);
        $filename = 'laporan_' . $period . '_' . Carbon::now()->format('Ymd_His') . '.csv';
        
        return response($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
    
    private function generateCsvContent($manuscriptStats, $userStats, $recentSubmissions, $period)
    {
        $lines = [];
        $lines[] = ['Laporan E-Jurnal - Periode: ' . ucfirst($period)];
        $lines[] = ['Generated: ' . Carbon::now()->format('d M Y H:i:s')];
        $lines[] = [];
        
        $lines[] = ['STATISTIK NASKAH'];
        $lines[] = ['Total', $manuscriptStats['total']];
        $lines[] = ['Submitted', $manuscriptStats['submitted']];
        $lines[] = ['Under Review', $manuscriptStats['under_review']];
        $lines[] = ['Revision Required', $manuscriptStats['revision_required']];
        $lines[] = ['Approved', $manuscriptStats['approved']];
        $lines[] = ['Rejected', $manuscriptStats['rejected']];
        $lines[] = ['Published', $manuscriptStats['published']];
        $lines[] = [];
        
        $lines[] = ['STATISTIK USER'];
        $lines[] = ['Total User', $userStats['total']];
        $lines[] = ['Authors', $userStats['authors']];
        $lines[] = ['Editors', $userStats['editors']];
        $lines[] = ['Admins', $userStats['admins']];
        $lines[] = ['User Baru', $userStats['new_this_period']];
        $lines[] = [];
        
        $lines[] = ['SUBMISSION TERBARU'];
        $lines[] = ['Judul', 'Author', 'Kategori', 'Status', 'Tanggal'];
        foreach ($recentSubmissions as $submission) {
            $lines[] = [
                $submission->title,
                $submission->author->name ?? '-',
                $submission->category->name ?? '-',
                ucfirst(str_replace('_', ' ', $submission->status)),
                $submission->created_at->format('d M Y'),
            ];
        }
        
        $output = fopen('php://temp', 'r+');
        foreach ($lines as $line) {
            fputcsv($output, $line);
        }
        rewind($output);
        return stream_get_contents($output);
    }
}