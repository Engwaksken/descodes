<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'title', 'meta_description', 'show_in_menu',
        'menu_order', 'is_published', 'template',
    ];

    protected function casts(): array
    {
        return [
            'show_in_menu' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('sort_order');
    }

    public function activeSections()
    {
        return $this->sections()->where('is_active', true);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeInMenu($query)
    {
        return $query->where('show_in_menu', true)->orderBy('menu_order');
    }
}
