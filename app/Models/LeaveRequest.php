<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    
    protected $fillable = [
        'user_id', 'leave_type', 'start_date', 'start_time', 'end_date', 'end_time',
        'comment', 'status', 'attachment', 'priority_level'
    ];
    
}
