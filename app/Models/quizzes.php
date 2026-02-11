<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class quizzes extends Model
{
    protected $table = 'quizzes';
    protected $fillable = ['id', 'title', 'description', 'created_at', 'updated_at', 'user_id'];
}
