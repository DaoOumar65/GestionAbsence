<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $table = 'absence_requests';

    protected $fillable = [
        'user_id',
        'leave_type',
        'start_date',
        'start_time',
        'end_date',
        'end_time',
        'comment',
        'status',
        'approved_by',
        'decision_date',
        'rejection_reason',
        'attachment',
        'priority_level',
        'updated_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'decision_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
