<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Manuscript;
use App\Models\ManuscriptAssignment;
use App\Models\ManuscriptReview;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $stats = [
            'assigned' => ManuscriptAssignment::where('editor_id', $userId)->where('status', 'assigned')->count(),
            'pending_review' => ManuscriptAssignment::where('editor_id', $userId)->where('status', 'accepted')->count(),
            'revision_required' => Manuscript::where('editor_id', $userId)->where('status', 'revision_required')->count(),
            'approved' => Manuscript::where('editor_id', $userId)->where('status', 'approved')->count(),
        ];

        $assignedManuscripts = ManuscriptAssignment::with(['manuscript.author', 'manuscript.category'])
            ->where('editor_id', $userId)
            ->orderBy('assigned_at', 'desc')
            ->limit(10)
            ->get();

        return view('editor.dashboard', compact('stats', 'assignedManuscripts'));
    }
}
