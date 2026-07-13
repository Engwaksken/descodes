<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    protected $fillable = ['user_id', 'name', 'email', 'phone', 'company', 'expertise', 'photo', 'bio', 'status'];

    public static function statuses(): array
    {
        return ['active' => 'Active', 'inactive' => 'Inactive'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ventures()
    {
        return $this->belongsToMany(Venture::class, 'venture_mentor')->withPivot('assigned_at')->withTimestamps();
    }

    public function activities()
    {
        return $this->hasMany(MentorActivity::class)->orderByDesc('activity_date');
    }
}
