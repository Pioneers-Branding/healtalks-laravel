<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** The Therapy Notes form for one session. Only the therapist who gave the session may read it. */
class SessionNote extends Model
{
    public const MOODS = [
        'happy' => ['🙂', 'Happy'], 'sad' => ['😞', 'Sad'], 'calm' => ['😌', 'Calm'],
        'tearful' => ['😢', 'Tearful'], 'angry' => ['😠', 'Angry'], 'neutral' => ['😐', 'Neutral'],
    ];

    /** Lines on the form for each list. */
    public const LISTS = ['points' => 4, 'plan' => 3];

    public const TEXTS = ['observations', 'safeguarding', 'resources', 'post_session', 'homework_patient', 'homework_therapist'];

    protected $fillable = ['content', 'author'];

    protected $hidden = ['content'];

    protected $casts = ['content' => 'encrypted:array'];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
