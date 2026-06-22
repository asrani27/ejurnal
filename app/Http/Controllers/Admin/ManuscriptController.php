<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manuscript;
use App\Models\ManuscriptAssignment;
use App\Models\User;
use Illuminate\Http\Request;

class ManuscriptController extends Controller
{
    public function index(Request $request)
    {
        $query = Manuscript::with(['author', 'category', 'manuscriptAssignments.editor']);

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('manuscript_no', 'like', '%' . $request->search . '%');
        }

        if ($request->has('has_editor')) {
            if ($request->has_editor === 'yes') {
                $query->whereNotNull('editor_id');
            } elseif ($request->has_editor === 'no') {
                $query->whereNull('editor_id');
            }
        }

        $manuscripts = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.manuscripts.index', compact('manuscripts'));
    }

    public function show(Manuscript $manuscript)
    {
        $manuscript->load(['author', 'category', 'editor', 'manuscriptAuthors', 'manuscriptKeywords', 'manuscriptFiles', 'manuscriptReviews', 'statusHistories', 'manuscriptAssignments.editor']);
        
        $editors = User::where('role', 'Editor')
                       ->where('is_active', true)
                       ->orderBy('name')
                       ->get();

        return view('admin.manuscripts.show', compact('manuscript', 'editors'));
    }

    public function assignEditor(Request $request, Manuscript $manuscript)
    {
        $request->validate([
            'editor_id' => 'required|exists:users,id',
        ]);

        $editor = User::where('role', 'Editor')
                      ->where('id', $request->editor_id)
                      ->firstOrFail();

        // Check if editor already assigned
        $existingAssignment = $manuscript->manuscriptAssignments()->where('editor_id', $request->editor_id)->first();
        
        if ($existingAssignment) {
            return redirect()->back()->with('error', 'Editor sudah ditugaskan pada naskah ini.');
        }

        // Create new assignment
        $isPrimary = !$manuscript->manuscriptAssignments()->where('is_primary', true)->exists();
        $oldStatus = $manuscript->status;
        
        $manuscript->manuscriptAssignments()->create([
            'editor_id' => $request->editor_id,
            'assigned_by' => auth()->id(),
            'assigned_at' => now(),
            'status' => 'assigned',
            'is_primary' => $isPrimary,
        ]);

        // Also update editor_id on manuscript for primary editor display
        if ($isPrimary) {
            $manuscript->update([
                'editor_id' => $request->editor_id,
                'status' => 'under_review',
            ]);
        }

        // Create status history
        $remarks = 'Editor ' . $editor->name . ' ditugaskan untuk mengelola naskah ini.' . ($isPrimary ? ' (Editor Utama)' : '');
        if ($isPrimary) {
            $remarks .= '. Status diubah menjadi "Ditinjau"';
        }
        
        $manuscript->statusHistories()->create([
            'old_status' => $oldStatus,
            'new_status' => $isPrimary ? 'under_review' : $oldStatus,
            'remarks' => $remarks,
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Editor berhasil ditugaskan.');
    }

    public function setPrimaryEditor(Request $request, Manuscript $manuscript)
    {
        $request->validate([
            'assignment_id' => 'required|exists:manuscript_assignments,id',
        ]);

        $assignment = $manuscript->manuscriptAssignments()->findOrFail($request->assignment_id);

        // Remove primary from all assignments
        $manuscript->manuscriptAssignments()->update(['is_primary' => false]);

        // Set this one as primary
        $assignment->update(['is_primary' => true]);

        // Update editor_id on manuscript
        $manuscript->update(['editor_id' => $assignment->editor_id]);

        return redirect()->back()->with('success', 'Editor utama berhasil diubah.');
    }

    public function removeEditor(Manuscript $manuscript, $assignmentId)
    {
        $assignment = $manuscript->manuscriptAssignments()->findOrFail($assignmentId);
        $editorName = $assignment->editor->name;
        $wasPrimary = $assignment->is_primary;

        $assignment->delete();

        // If was primary, set another editor as primary and update manuscript editor_id
        if ($wasPrimary) {
            $firstAssignment = $manuscript->manuscriptAssignments()->first();
            if ($firstAssignment) {
                $firstAssignment->update(['is_primary' => true]);
                $manuscript->update(['editor_id' => $firstAssignment->editor_id]);
            } else {
                // No more editors, clear editor_id
                $manuscript->update(['editor_id' => null]);
            }
        }

        return redirect()->back()->with('success', 'Editor ' . $editorName . ' berhasil dihapus.');
    }

    public function updateStatus(Request $request, Manuscript $manuscript)
    {
        $request->validate([
            'status' => 'required|in:draft,submitted,under_review,revision_required,approved,rejected,published',
            'remarks' => 'nullable|string',
        ]);

        $oldStatus = $manuscript->status;
        $manuscript->update(['status' => $request->status]);

        $manuscript->statusHistories()->create([
            'old_status' => $oldStatus,
            'new_status' => $request->status,
            'remarks' => $request->remarks,
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Status manuscript berhasil diperbarui.');
    }
}
