<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // フォームから保存を許可するカラム
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'due_date',
    ];

    // プロジェクトは1人のユーザーに属する
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // プロジェクトは複数のタスクを持つ（1対多）
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}