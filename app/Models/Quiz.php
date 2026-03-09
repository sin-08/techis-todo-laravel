<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    // テーブル名が quizzes であることを明示（念のため）
    protected $table = 'quizzes';

    // 一括代入を許可するカラムを定義する
    protected $fillable = ['name', 'type'];
}