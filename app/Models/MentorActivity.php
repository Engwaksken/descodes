<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorActivity extends Model
{
    protected $fillable = ['mentor_id', 'venture_id', 'title', 'notes', 'activity_date'];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
        ];
    }

    public function mentor()
    {
        return $this->belongsTo(Mentor::class);
    }

    public function venture()
    {
        return $this->belongsTo(Venture::class);
    }
}
