<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_id', 'title', 'subtitle', 'description',
        'icon', 'color', 'image', 'badge', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /** Icon names available in the shared inline SVG icon set */
    public static function iconOptions(): array
    {
        return [
            'layers','grid','hub','bulb','check','trend','coins','rocket','user','chart',
            'unlock','scale','eye','target','shield','impact','inclusion','leaf','collab',
            'book','health','globe','palette','incubate','briefcase','digital','capital',
            'partnership','pipeline','jobs','purpose','network','tech','mail','phone','pin',
        ];
    }
}
