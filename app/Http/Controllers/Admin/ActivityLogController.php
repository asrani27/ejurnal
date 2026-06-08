<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');
        
        // Filter by search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('activity', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('module', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by module
        if ($request->has('module') && $request->module) {
            $query->where('module', $request->module);
        }
        
        // Filter by user
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }
        
        // Filter by date range
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        
        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        $logs = $query->orderBy('created_at', 'desc')->paginate(25);
        
        // Get modules for filter dropdown
        $modules = ActivityLog::select('module')->distinct()->pluck('module');
        
        return view('admin.activity-logs.index', compact('logs', 'modules'));
    }
    
    public function show(ActivityLog $activityLog)
    {
        $activityLog->load('user');
        return view('admin.activity-logs.show', compact('activityLog'));
    }
    
    public function destroy(ActivityLog $activityLog)
    {
        $activityLog->delete();
        
        return redirect()->route('admin.activity-logs.index')
            ->with('success', 'Log aktivitas berhasil dihapus.');
    }
    
    public function clearOld()
    {
        // Clear logs older than 90 days
        $cutoffDate = now()->subDays(90);
        $deleted = ActivityLog::where('created_at', '<', $cutoffDate)->delete();
        
        return redirect()->route('admin.activity-logs.index')
            ->with('success', $deleted . ' log aktivitas lama berhasil dihapus.');
    }
}