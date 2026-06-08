<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreManuscriptRequest;
use App\Http\Requests\UpdateManuscriptRequest;
use App\Models\Manuscript;
use App\Models\ManuscriptAuthor;
use App\Models\ManuscriptFile;
use App\Models\ManuscriptKeyword;
use App\Models\ManuscriptStatusHistory;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ManuscriptController extends Controller
{
    public function index(Request $request)
    {
        $query = Manuscript::where('author_id', auth()->id())
            ->with('category');

        if ($request->has('search') && $request->search !== '') {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('manuscript_no', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $manuscripts = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('author.manuscripts.index', compact('manuscripts'));
    }

    public function create()
    {
        $categories = \App\Models\Category::where('status', true)->orderBy('name')->get();
        return view('author.manuscripts.create', compact('categories'));
    }

    public function store(StoreManuscriptRequest $request)
    {
        $manuscript = Manuscript::create([
            'manuscript_no' => 'MSN-' . Str::upper(Str::random(6)),
            'author_id' => auth()->id(),
            'title' => $request->title,
            'abstract' => $request->abstract,
            'category_id' => $request->category_id,
            'review_type' => $request->review_type,
            'open_access' => $request->open_access ?? true,
            'status' => 'draft',
        ]);

        if ($request->has('keywords')) {
            foreach ($request->keywords as $keyword) {
                ManuscriptKeyword::create([
                    'manuscript_id' => $manuscript->id,
                    'keyword' => $keyword,
                ]);
            }
        }

        if ($request->has('authors')) {
            foreach ($request->authors as $index => $author) {
                ManuscriptAuthor::create([
                    'manuscript_id' => $manuscript->id,
                    'name' => $author['name'],
                    'email' => $author['email'],
                    'institution' => $author['institution'] ?? null,
                    'is_corresponding' => isset($author['is_corresponding']),
                    'author_order' => $index + 1,
                ]);
            }
        }

        ManuscriptStatusHistory::create([
            'manuscript_id' => $manuscript->id,
            'old_status' => null,
            'new_status' => 'draft',
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        // Handle manuscript file upload
        if ($request->hasFile('manuscript_file')) {
            $file = $request->file('manuscript_file');
            $fileName = 'MSN-' . $manuscript->id . '_v1.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('manuscripts/' . $manuscript->id, $fileName, 'public');
            
            ManuscriptFile::create([
                'manuscript_id' => $manuscript->id,
                'file_name' => $fileName,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => 'manuscript',
                'file_size' => $file->getSize(),
                'version' => 1,
                'uploaded_by' => auth()->id(),
            ]);
        }

        return redirect()->route('author.manuscripts.show', $manuscript)->with('success', 'Manuskrip berhasil dibuat.');
    }

    public function show(Manuscript $manuscript)
    {
        $this->authorize('view', $manuscript);

        $manuscript->load(['category', 'manuscriptAuthors', 'manuscriptKeywords', 'manuscriptFiles', 'manuscriptReviews', 'statusHistories']);

        return view('author.manuscripts.show', compact('manuscript'));
    }

    public function edit(Manuscript $manuscript)
    {
        $this->authorize('update', $manuscript);

        $manuscript->load(['manuscriptAuthors', 'manuscriptKeywords', 'manuscriptFiles']);
        $categories = \App\Models\Category::where('status', true)->orderBy('name')->get();

        return view('author.manuscripts.edit', compact('manuscript', 'categories'));
    }

    public function update(UpdateManuscriptRequest $request, Manuscript $manuscript)
    {
        $this->authorize('update', $manuscript);

        $manuscript->update($request->validated());

        if ($request->has('keywords')) {
            $manuscript->manuscriptKeywords()->delete();
            foreach ($request->keywords as $keyword) {
                ManuscriptKeyword::create([
                    'manuscript_id' => $manuscript->id,
                    'keyword' => $keyword,
                ]);
            }
        }

        if ($request->has('authors')) {
            $manuscript->manuscriptAuthors()->delete();
            foreach ($request->authors as $index => $author) {
                ManuscriptAuthor::create([
                    'manuscript_id' => $manuscript->id,
                    'name' => $author['name'],
                    'email' => $author['email'],
                    'institution' => $author['institution'] ?? null,
                    'is_corresponding' => isset($author['is_corresponding']),
                    'author_order' => $index + 1,
                ]);
            }
        }

        // Handle manuscript file upload
        if ($request->hasFile('manuscript_file')) {
            // For revision_required status: create new version (preserve old files)
            // For draft status: replace existing file
            if ($manuscript->status === 'revision_required') {
                $existingFiles = $manuscript->manuscriptFiles()->where('file_type', 'manuscript')->count();
                $newVersion = $existingFiles + 1;
                
                $file = $request->file('manuscript_file');
                $fileName = 'MSN-' . $manuscript->id . '_v' . $newVersion . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('manuscripts/' . $manuscript->id, $fileName, 'public');
                
                ManuscriptFile::create([
                    'manuscript_id' => $manuscript->id,
                    'file_name' => $fileName,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_type' => 'manuscript',
                    'file_size' => $file->getSize(),
                    'version' => $newVersion,
                    'uploaded_by' => auth()->id(),
                ]);
            } else {
                // Draft status: delete old files and replace with new one
                $oldFiles = $manuscript->manuscriptFiles()->where('file_type', 'manuscript')->get();
                foreach ($oldFiles as $oldFile) {
                    Storage::disk('public')->delete($oldFile->file_path);
                    $oldFile->delete();
                }
                
                $file = $request->file('manuscript_file');
                $fileName = 'MSN-' . $manuscript->id . '_v1.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('manuscripts/' . $manuscript->id, $fileName, 'public');
                
                ManuscriptFile::create([
                    'manuscript_id' => $manuscript->id,
                    'file_name' => $fileName,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_type' => 'manuscript',
                    'file_size' => $file->getSize(),
                    'version' => 1,
                    'uploaded_by' => auth()->id(),
                ]);
            }
        }

        return redirect()->route('author.manuscripts.show', $manuscript)->with('success', 'Manuskrip berhasil diperbarui.');
    }

    public function submit(Manuscript $manuscript)
    {
        $this->authorize('submit', $manuscript);

        $oldStatus = $manuscript->status;
        $manuscript->update([
            'status' => 'submitted',
            'submission_date' => now(),
        ]);

        ManuscriptStatusHistory::create([
            'manuscript_id' => $manuscript->id,
            'old_status' => $oldStatus,
            'new_status' => 'submitted',
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        (new NotificationService())->notifyAdmins(
            'Manuskrip Baru',
            "Manuskrip '{$manuscript->title}' telah disubmit dan menunggu review.",
            route('admin.manuscripts.show', $manuscript)
        );

        return redirect()->route('author.manuscripts.index')->with('success', 'Manuskrip berhasil disubmit.');
    }

    public function destroy(Manuscript $manuscript)
    {
        $this->authorize('delete', $manuscript);

        $manuscript->delete();

        return redirect()->route('author.manuscripts.index')->with('success', 'Manuskrip berhasil dihapus.');
    }

    public function submitRevision(Manuscript $manuscript)
    {
        $this->authorize('submitRevision', $manuscript);

        $oldStatus = $manuscript->status;
        $manuscript->update([
            'status' => 'submitted',
        ]);

        ManuscriptStatusHistory::create([
            'manuscript_id' => $manuscript->id,
            'old_status' => $oldStatus,
            'new_status' => 'submitted',
            'remarks' => 'Revisi submitted oleh author',
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        (new NotificationService())->notifyAdmins(
            'Revisi Manuskrip',
            "Manuskrip '{$manuscript->title}' telah direvisi dan disubmit ulang untuk review.",
            route('admin.manuscripts.show', $manuscript)
        );

        return redirect()->route('author.manuscripts.show', $manuscript)->with('success', 'Revisi berhasil disubmit. Manuskrip Anda akan ditinjau kembali oleh editor.');
    }
}
