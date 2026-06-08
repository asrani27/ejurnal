<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Models\Manuscript;
use App\Models\ManuscriptAssignment;
use App\Models\ManuscriptNote;
use App\Models\ManuscriptStatusHistory;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $query = Manuscript::whereHas('manuscriptAssignments', function ($query) use ($userId) {
            $query->where('editor_id', $userId);
        })
            ->with(['author', 'category']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search !== '') {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('manuscript_no', 'like', '%' . $request->search . '%');
            });
        }

        $journals = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('editor.journals.index', compact('journals'));
    }

    public function show(Manuscript $journal)
    {
        $userId = auth()->id();
        $manuscript = $journal;
        // Check if editor is assigned to this manuscript
        $assignment = ManuscriptAssignment::where('manuscript_id', $manuscript->id)
            ->where('editor_id', $userId)
            ->first();

        // If no assignment exists, check if this is a valid manuscript
        // We still allow viewing but with limited/no actions
        if (!$assignment) {
            // Check if the manuscript exists
            if (!$manuscript->exists) {
                abort(404);
            }

            // Check if user has any role that can view manuscripts
            // For now, we redirect to index if not assigned
            // But we could also show a "not assigned" view
            return redirect()->route('editor.journals.index')
                ->with('error', 'Anda belum ditugaskan untuk mereview manuskrip ini.');
        }

        $manuscript->load(['author', 'category', 'manuscriptAuthors', 'manuscriptKeywords', 'manuscriptFiles', 'manuscriptReviews' => function ($query) {
            $query->orderBy('reviewed_at', 'desc');
        }, 'manuscriptNotes' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }, 'statusHistories' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        // Get all editors assigned to this manuscript
        $allEditors = $manuscript->manuscriptAssignments()->with('editor')->get();

        return view('editor.journals.show', compact('manuscript', 'assignment', 'allEditors'));
    }

    public function storeNote(StoreNoteRequest $request, Manuscript $manuscript)
    {
        $assignment = ManuscriptAssignment::where('manuscript_id', $manuscript->id)
            ->where('editor_id', auth()->id())
            ->first();

        if (!$assignment) {
            abort(403);
        }

        ManuscriptNote::create([
            'manuscript_id' => $manuscript->id,
            'user_id' => auth()->id(),
            'note' => $request->note,
            'is_visible_author' => $request->boolean('is_visible_author'),
        ]);

        return redirect()->back()->with('success', 'Catatan berhasil ditambahkan.');
    }

    public function requestRevision(Request $request, Manuscript $manuscript)
    {
        $this->validateEditorAccess($manuscript);

        $request->validate([
            'revision_notes' => 'required|string|min:10',
        ]);

        $oldStatus = $manuscript->status;
        $manuscript->update([
            'status' => 'revision_required',
        ]);

        ManuscriptStatusHistory::create([
            'manuscript_id' => $manuscript->id,
            'old_status' => $oldStatus,
            'new_status' => 'revision_required',
            'remarks' => $request->revision_notes,
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        // Add note visible to author
        ManuscriptNote::create([
            'manuscript_id' => $manuscript->id,
            'user_id' => auth()->id(),
            'note' => $request->revision_notes,
            'is_visible_author' => true,
        ]);

        (new NotificationService())->notify(
            $manuscript->author_id,
            'Revisi Diperlukan',
            "Manuskrip '{$manuscript->title}' memerlukan revisi. Silakan perbaiki sesuai catatan editor.",
            route('author.manuscripts.show', $manuscript)
        );

        return redirect()->back()->with('success', 'Permintaan revisi berhasil dikirim.');
    }

    public function approve(Request $request, Manuscript $manuscript)
    {
        $this->validateEditorAccess($manuscript);

        $request->validate([
            'approval_notes' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $manuscript->status;
        $manuscript->update([
            'status' => 'approved',
        ]);

        ManuscriptStatusHistory::create([
            'manuscript_id' => $manuscript->id,
            'old_status' => $oldStatus,
            'new_status' => 'approved',
            'remarks' => $request->approval_notes ?? 'Jurnal disetujui oleh editor.',
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        (new NotificationService())->notify(
            $manuscript->author_id,
            'Jurnal Disetujui',
            "Manuskrip '{$manuscript->title}' telah disetujui dan siap untuk dipublikasikan.",
            route('author.manuscripts.show', $manuscript)
        );

        return redirect()->back()->with('success', 'Jurnal berhasil disetujui.');
    }

    public function reject(Request $request, Manuscript $manuscript)
    {
        $this->validateEditorAccess($manuscript);

        $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);

        $oldStatus = $manuscript->status;
        $manuscript->update([
            'status' => 'rejected',
        ]);

        ManuscriptStatusHistory::create([
            'manuscript_id' => $manuscript->id,
            'old_status' => $oldStatus,
            'new_status' => 'rejected',
            'remarks' => $request->rejection_reason,
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        // Add note visible to author
        ManuscriptNote::create([
            'manuscript_id' => $manuscript->id,
            'user_id' => auth()->id(),
            'note' => $request->rejection_reason,
            'is_visible_author' => true,
        ]);

        (new NotificationService())->notify(
            $manuscript->author_id,
            'Jurnal Ditolak',
            "Maaf, manuskrip '{$manuscript->title}' tidak dapat diterima. Silakan lihat catatan untuk informasi lebih lanjut.",
            route('author.manuscripts.show', $manuscript)
        );

        return redirect()->back()->with('success', 'Jurnal berhasil ditolak.');
    }

    public function publish(Manuscript $manuscript)
    {
        // Only primary editor can publish
        $assignment = ManuscriptAssignment::where('manuscript_id', $manuscript->id)
            ->where('editor_id', auth()->id())
            ->where('is_primary', true)
            ->first();

        if (!$assignment) {
            abort(403, 'Hanya editor utama yang dapat mempublikasikan jurnal.');
        }

        if ($manuscript->status !== 'approved') {
            return redirect()->back()->with('error', 'Jurnal harus disetujui terlebih dahulu sebelum dipublikasikan.');
        }

        $manuscript->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        ManuscriptStatusHistory::create([
            'manuscript_id' => $manuscript->id,
            'old_status' => 'approved',
            'new_status' => 'published',
            'remarks' => 'Jurnal berhasil dipublikasikan.',
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        (new NotificationService())->notify(
            $manuscript->author_id,
            'Jurnal Terbit',
            "Selamat! Manuskrip '{$manuscript->title}' telah berhasil dipublikasikan di eJurnal.",
            route('author.manuscripts.show', $manuscript)
        );

        return redirect()->back()->with('success', 'Jurnal berhasil dipublikasikan.');
    }

    /**
     * Validate that the current user is assigned as editor to this manuscript
     */
    private function validateEditorAccess(Manuscript $manuscript)
    {
        $isAssigned = ManuscriptAssignment::where('manuscript_id', $manuscript->id)
            ->where('editor_id', auth()->id())
            ->exists();

        if (!$isAssigned) {
            abort(403);
        }
    }
}
