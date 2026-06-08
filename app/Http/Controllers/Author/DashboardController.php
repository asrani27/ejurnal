<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Manuscript;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $stats = [
            'total' => Manuscript::where('author_id', $userId)->count(),
            'draft' => Manuscript::where('author_id', $userId)->where('status', 'draft')->count(),
            'under_review' => Manuscript::where('author_id', $userId)->where('status', 'under_review')->count(),
            'approved' => Manuscript::where('author_id', $userId)->where('status', 'approved')->count(),
            'rejected' => Manuscript::where('author_id', $userId)->where('status', 'rejected')->count(),
            'published' => Manuscript::where('author_id', $userId)->where('status', 'published')->count(),
        ];

        $recentManuscripts = Manuscript::where('author_id', $userId)
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('author.dashboard', compact('stats', 'recentManuscripts'));
    }
}
