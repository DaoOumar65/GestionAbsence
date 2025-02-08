<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demandes extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'motif',
        'date_debut',
        'date_fin',
        'etat',
        'justificatif',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}