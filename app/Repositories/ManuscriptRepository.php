<?php

namespace App\Repositories;

use App\Models\Manuscript;
use App\Models\ManuscriptStatusHistory;
use App\Repositories\Contracts\ManuscriptRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ManuscriptRepository implements ManuscriptRepositoryInterface
{
    public function findById(int $id): ?Manuscript
    {
        return Manuscript::with(['author', 'category', 'editor', 'manuscriptAuthors', 'manuscriptKeywords'])
            ->find($id);
    }

    public function findByManuscriptNo(string $manuscriptNo): ?Manuscript
    {
        return Manuscript::where('manuscript_no', $manuscriptNo)
            ->with(['author', 'category', 'editor'])
            ->first();
    }

    public function getByAuthor(int $authorId, array $filters = []): Collection
    {
        $query = Manuscript::where('author_id', $authorId)
            ->with(['category']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getByStatus(string $status, array $filters = []): Collection
    {
        $query = Manuscript::where('status', $status)
            ->with(['author', 'category']);

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getPendingReview(): Collection
    {
        return Manuscript::whereIn('status', ['submitted', 'under_review'])
            ->with(['author', 'category'])
            ->orderBy('submission_date', 'asc')
            ->get();
    }

    public function create(array $data): Manuscript
    {
        $data['manuscript_no'] = 'MSN-' . Str::upper(Str::random(6));
        $data['status'] = $data['status'] ?? 'draft';

        $manuscript = Manuscript::create($data);

        ManuscriptStatusHistory::create([
            'manuscript_id' => $manuscript->id,
            'old_status' => null,
            'new_status' => $manuscript->status,
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        return $manuscript;
    }

    public function update(int $id, array $data): Manuscript
    {
        $manuscript = Manuscript::findOrFail($id);
        $manuscript->update($data);
        return $manuscript->fresh();
    }

    public function delete(int $id): bool
    {
        $manuscript = Manuscript::findOrFail($id);
        return $manuscript->delete();
    }

    public function changeStatus(int $id, string $status, ?string $remarks = null): Manuscript
    {
        $manuscript = Manuscript::findOrFail($id);
        $oldStatus = $manuscript->status;

        $manuscript->update(['status' => $status]);

        ManuscriptStatusHistory::create([
            'manuscript_id' => $manuscript->id,
            'old_status' => $oldStatus,
            'new_status' => $status,
            'remarks' => $remarks,
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        return $manuscript->fresh();
    }
}
