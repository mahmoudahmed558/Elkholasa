<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    
    protected $fillable = [
        'user_id',
        'title',
        'original_filename',
        'storage_path',
        'status',
        'extracted_text',
        'summary',
        'mind_map_json',
        'quiz_json'
    ];


    public function user(){
        return $this->belongsTo(User::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
