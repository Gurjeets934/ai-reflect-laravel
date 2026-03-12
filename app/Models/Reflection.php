<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reflection extends Model
{
    //
    protected $fillable = [
    'user_id',
    'content',
    'mood',
    'ai_mood',
    'ai_score',
    'ai_advice'
];

public function user()
{
    return $this->belongsTo(User::class);
}
}
