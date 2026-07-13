<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cohort extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'start_date', 'end_date', 'status'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function ventures()
    {
        return $this->hasMany(Venture::class);
    }

    public static function statuses(): array
    {
        return ['upcoming' => 'Upcoming', 'active' => 'Active', 'completed' => 'Completed'];
    }
}
