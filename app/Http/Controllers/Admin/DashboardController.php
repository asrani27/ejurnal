<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Manuscript;
use App\Models\ManuscriptReview;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

        $stats = [
            'total_users' => User::count(),
            'total_manuscripts' => Manuscript::count(),
            'pending_approval' => Manuscript::whereIn('status', ['submitted', 'under_review'])->count(),
            'active_journals' => Manuscript::where('status', 'published')->count(),
            'new_users_this_week' => User::where('created_at', '>=', $startOfWeek)->count(),
            'pending_user_approvals' => User::where('is_active', false)->orWhereNull('email_verified_at')->count(),
        ];

        // Monthly submissions for the chart (last 8 months)
        $monthlySubmissions = [];
        for ($i = 7; $i >= 0; $i--) {
            $monthStart = $now->copy()->subMonths($i)->startOfMonth();
            $monthEnd = $now->copy()->subMonths($i)->endOfMonth();
            $count = Manuscript::whereBetween('submission_date', [$monthStart, $monthEnd])->count();
            $monthlySubmissions[] = [
                'month' => $monthStart->format('M'),
                'count' => $count,
            ];
        }

        // Calculate growth percentage
        $currentMonthSubmissions = Manuscript::whereBetween('submission_date', [$startOfMonth, $now])->count();
        $lastMonthSubmissions = Manuscript::whereBetween('submission_date', [$startOfLastMonth, $endOfLastMonth])->count();
        
        if ($lastMonthSubmissions > 0) {
            $growthPercentage = round((($currentMonthSubmissions - $lastMonthSubmissions) / $lastMonthSubmissions) * 100, 1);
        } else {
            $growthPercentage = $currentMonthSubmissions > 0 ? 100 : 0;
        }

        $recentActivity = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentManuscripts = Manuscript::with(['author', 'category'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $statusDistribution = [
            'draft' => Manuscript::where('status', 'draft')->count(),
            'submitted' => Manuscript::where('status', 'submitted')->count(),
            'under_review' => Manuscript::where('status', 'under_review')->count(),
            'revision_required' => Manuscript::where('status', 'revision_required')->count(),
            'approved' => Manuscript::where('status', 'approved')->count(),
            'rejected' => Manuscript::where('status', 'rejected')->count(),
            'published' => Manuscript::where('status', 'published')->count(),
        ];

        // Get max value for chart normalization
        $maxSubmission = max(array_column($monthlySubmissions, 'count'));
        $normalizedSubmissions = array_map(function($item) use ($maxSubmission) {
            $item['height'] = $maxSubmission > 0 ? round(($item['count'] / $maxSubmission) * 100) : 0;
            return $item;
        }, $monthlySubmissions);

        return view('admin.dashboard', compact(
            'stats', 
            'recentActivity', 
            'recentManuscripts', 
            'statusDistribution',
            'normalizedSubmissions',
            'growthPercentage',
            'currentMonthSubmissions'
        ));
    }
}
