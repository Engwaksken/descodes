<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id', 'section_key', 'section_type', 'title',
        'subtitle', 'content', 'image', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function items()
    {
        return $this->hasMany(SectionItem::class)->orderBy('sort_order');
    }

    public function activeItems()
    {
        return $this->items()->where('is_active', true);
    }

    /** Available layout types -> label, shown in the admin dropdown */
    public static function types(): array
    {
        return [
            'hero'        => 'Hero (homepage banner)',
            'about_stats' => 'About + Stat Cards',
            'richtext'    => 'Rich Text Block',
            'two_col'     => 'Two Column Cards',
            'card_grid'   => 'Card Grid (icons)',
            'columns'     => 'Columns (dark pillars)',
            'timeline'    => 'Timeline / Growth Steps',
            'promise'     => 'Promise Grid (dark)',
            'cta'         => 'Call To Action Banner',
            'contact'     => 'Contact Form',
        ];
    }
}
