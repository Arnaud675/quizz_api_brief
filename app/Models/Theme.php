<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = ['phase_id', 'title', 'description', 'order'];

    public function phase()
    {
        return $this->belongsTo(Phase::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
