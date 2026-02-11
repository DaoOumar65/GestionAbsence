<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'category',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'reason',
        'status',
        'approved_by',
        'decision_date',
        'rejection_reason',
        'attachment',
        'days_count'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'decision_date' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($request) {
            $request->days_count = $request->calculateDays();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function calculateDays()
    {
        return Carbon::parse($this->start_date)->diffInDays(Carbon::parse($this->end_date)) + 1;
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeConge($query)
    {
        return $query->where('type', 'conge');
    }

    public function scopeAbsence($query)
    {
        return $query->where('type', 'absence');
    }
}
