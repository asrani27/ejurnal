<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Manuscript extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'manuscript_no',
        'author_id',
        'category_id',
        'editor_id',
        'title',
        'abstract',
        'submission_date',
        'review_type',
        'open_access',
        'plagiarism_score',
        'citation_score',
        'status',
        'published_at',
    ];

    protected $casts = [
        'open_access' => 'boolean',
        'submission_date' => 'date',
        'published_at' => 'datetime',
        'plagiarism_score' => 'decimal:2',
        'citation_score' => 'decimal:2',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function manuscriptAuthors(): HasMany
    {
        return $this->hasMany(ManuscriptAuthor::class);
    }

    public function manuscriptKeywords(): HasMany
    {
        return $this->hasMany(ManuscriptKeyword::class);
    }

    public function manuscriptFiles(): HasMany
    {
        return $this->hasMany(ManuscriptFile::class);
    }

    public function manuscriptReviews(): HasMany
    {
        return $this->hasMany(ManuscriptReview::class);
    }

    public function manuscriptNotes(): HasMany
    {
        return $this->hasMany(ManuscriptNote::class);
    }

    public function manuscriptAssignments(): HasMany
    {
        return $this->hasMany(ManuscriptAssignment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ManuscriptStatusHistory::class);
    }

    public function primaryEditor()
    {
        return $this->hasOne(ManuscriptAssignment::class)->where('is_primary', true);
    }

    public function getPrimaryEditorAttribute()
    {
        $assignment = $this->manuscriptAssignments()->where('is_primary', true)->first();
        return $assignment ? $assignment->editor : null;
    }

    public function getAllEditorsAttribute()
    {
        return $this->manuscriptAssignments()
            ->with('editor')
            ->get()
            ->pluck('editor')
            ->filter();
    }
}
