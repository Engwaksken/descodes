<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venture extends Model
{
    protected $fillable = [
        'user_id', 'cohort_id', 'name', 'founder_name', 'email', 'phone',
        'sector', 'stage', 'website', 'logo', 'description', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cohort()
    {
        return $this->belongsTo(Cohort::class);
    }

    public function mentors()
    {
        return $this->belongsToMany(Mentor::class, 'venture_mentor')->withPivot('assigned_at')->withTimestamps();
    }

    public function activities()
    {
        return $this->hasMany(MentorActivity::class)->orderByDesc('activity_date');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public static function sectors(): array
    {
        return ['Agritech & Food Systems', 'EdTech & Skills Development', 'FinTech & Digital Commerce', 'HealthTech', 'ClimateTech & Green Innovation', 'Creative & Digital Economy', 'Other'];
    }

    public static function stages(): array
    {
        return ['Idea', 'Validation', 'Traction', 'Investment', 'Scale'];
    }

    public static function statuses(): array
    {
        return ['pending' => 'Pending Review', 'approved' => 'Approved', 'rejected' => 'Rejected'];
    }
}
