<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investor extends Model
{
    protected $fillable = [
        'user_id', 'name', 'organization', 'investor_type', 'email',
        'phone', 'website', 'focus_areas', 'bio', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public static function types(): array
    {
        return ['investor' => 'Investor', 'donor' => 'Donor'];
    }

    public static function statuses(): array
    {
        return ['pending' => 'Pending Review', 'approved' => 'Approved', 'rejected' => 'Rejected'];
    }
}
