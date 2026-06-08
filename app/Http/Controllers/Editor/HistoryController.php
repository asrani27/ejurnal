<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Manuscript;
use App\Models\ManuscriptReview;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $reviews = ManuscriptReview::where('user_id', $userId)
            ->with(['manuscript.author', 'manuscript.category'])
            ->orderBy('reviewed_at', 'desc')
            ->paginate(20);

        return view('editor.history.index', compact('reviews'));
    }
}