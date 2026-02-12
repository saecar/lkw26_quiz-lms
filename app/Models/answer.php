<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class answer extends Model
{
    protected $table = 'answers';
    protected $fillable = ['id', 'question_id', 'answer_text', 'user_id', 'created_at', 'updated_at'];
    public function questions(){
        return $this->belongsTo(questions::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
