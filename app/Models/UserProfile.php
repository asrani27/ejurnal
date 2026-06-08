<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'institution',
        'department',
        'academic_role',
        'phone',
        'biography',
        'photo',
        'header_image',
        'language',
        'notification_email',
        'notification_push',
        'notification_weekly',
    ];

    protected $casts = [
        'notification_email' => 'boolean',
        'notification_push' => 'boolean',
        'notification_weekly' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
