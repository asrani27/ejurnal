<?php

namespace App\Services;

use App\Models\Manuscript;
use App\Models\ManuscriptAuthor;
use App\Models\ManuscriptKeyword;
use App\Models\ManuscriptStatusHistory;
use App\Repositories\Contracts\ManuscriptRepositoryInterface;
use Illuminate\Support\Str;

class ManuscriptService
{
    protected $manuscriptRepository;
    protected $notificationService;

    public function __construct(
        ManuscriptRepositoryInterface $manuscriptRepository,
        NotificationService $notificationService
    ) {
        $this->manuscriptRepository = $manuscriptRepository;
        $this->notificationService = $notificationService;
    }

    public function create(array $data): Manuscript
    {
        $data['author_id'] = auth()->id();
        $data['manuscript_no'] = 'MSN-' . Str::upper(Str::random(6));
        $data['status'] = 'draft';

        $manuscript = $this->manuscriptRepository->create($data);

        if (isset($data['keywords'])) {
            $this->syncKeywords($manuscript, $data['keywords']);
        }

        if (isset($data['authors'])) {
            $this->syncAuthors($manuscript, $data['authors']);
        }

        return $manuscript->load(['category', 'manuscriptAuthors', 'manuscriptKeywords']);
    }

    public function update(int $id, array $data): Manuscript
    {
        $manuscript = $this->manuscriptRepository->update($id, $data);

        if (isset($data['keywords'])) {
            $this->syncKeywords($manuscript, $data['keywords']);
        }

        if (isset($data['authors'])) {
            $this->syncAuthors($manuscript, $data['authors']);
        }

        return $manuscript->load(['category', 'manuscriptAuthors', 'manuscriptKeywords']);
    }

    public function submit(int $id): Manuscript
    {
        $manuscript = $this->manuscriptRepository->findById($id);
        
        $manuscript = $this->manuscriptRepository->changeStatus($id, 'submitted', 'Submitted by author');

        $this->notificationService->notifyAdmins(
            'Manuskrip Baru',
            "Manuskrip '{$manuscript->title}' telah disubmit.",
            route('admin.manuscripts.show', $manuscript)
        );

        return $manuscript;
    }

    public function assignEditor(int $id, int $editorId): Manuscript
    {
        return $this->manuscriptRepository->update($id, ['editor_id' => $editorId]);
    }

    public function changeStatus(int $id, string $status, ?string $remarks = null): Manuscript
    {
        $manuscript = $this->manuscriptRepository->changeStatus($id, $status, $remarks);

        $this->notificationService->notify(
            $manuscript->author_id,
            'Status Diperbarui',
            "Manuskrip '{$manuscript->title}' status berubah menjadi: {$status}",
            route('author.manuscripts.show', $manuscript)
        );

        return $manuscript;
    }

    protected function syncKeywords(Manuscript $manuscript, array $keywords): void
    {
        $manuscript->manuscriptKeywords()->delete();

        foreach ($keywords as $keyword) {
            ManuscriptKeyword::create([
                'manuscript_id' => $manuscript->id,
                'keyword' => $keyword,
            ]);
        }
    }

    protected function syncAuthors(Manuscript $manuscript, array $authors): void
    {
        $manuscript->manuscriptAuthors()->delete();

        foreach ($authors as $index => $author) {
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
}
