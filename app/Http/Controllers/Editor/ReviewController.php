<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Manuscript;
use App\Models\ManuscriptAssignment;
use App\Models\ManuscriptReview;
use App\Models\ManuscriptStatusHistory;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $manuscripts = Manuscript::whereHas('manuscriptAssignments', function ($query) use ($userId) {
            $query->where('editor_id', $userId);
        })
        ->with(['author', 'category'])
        ->orderBy('created_at', 'desc')
        ->paginate(20);

        return view('editor.reviews.index', compact('manuscripts'));
    }

    public function show(Manuscript $manuscript)
    {
        $manuscript->load(['author', 'category', 'manuscriptAuthors', 'manuscriptKeywords', 'manuscriptFiles', 'manuscriptReviews', 'statusHistories']);

        return view('editor.reviews.show', compact('manuscript'));
    }

    public function storeReview(StoreReviewRequest $request, Manuscript $manuscript)
    {
        ManuscriptReview::create([
            'manuscript_id' => $manuscript->id,
            'user_id' => auth()->id(),
            'score' => $request->score,
            'decision' => $request->decision,
            'comments' => $request->comments,
            'reviewed_at' => now(),
        ]);

        $newStatus = match ($request->decision) {
            'approved' => 'approved',
            'minor_revision', 'major_revision' => 'revision_required',
            'rejected' => 'rejected',
            default => $manuscript->status,
        };

        if ($newStatus !== $manuscript->status) {
            $oldStatus = $manuscript->status;
            $manuscript->update(['status' => $newStatus]);

            ManuscriptStatusHistory::create([
                'manuscript_id' => $manuscript->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'remarks' => "Review decision: {$request->decision}",
                'changed_by' => auth()->id(),
                'created_at' => now(),
            ]);
        }

        (new NotificationService())->notify(
            $manuscript->author_id,
            'Manuskrip Di Review',
            "Manuskrip '{$manuscript->title}' telah direview dengan keputusan: {$request->decision}",
            route('author.manuscripts.show', $manuscript)
        );

        return redirect()->route('editor.reviews.index')->with('success', 'Review berhasil disimpan.');
    }
}
