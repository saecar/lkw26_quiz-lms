<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class questions extends Model
{
    protected $table = 'questions';
    protected $fillable = ['id', 'quiz_id', 'question_text', 'created_at', 'updated_at'];
}
