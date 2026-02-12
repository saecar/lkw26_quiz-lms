<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class quizzes extends Model
{
    protected $table = 'quizzes';
    protected $fillable = ['id', 'user_id', 'title', 'description', 'created_at', 'updated_at', 'user_id'];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function questions(){
        return $this->hasMany(questions::class, 'quiz_id', 'id');
    }
}
