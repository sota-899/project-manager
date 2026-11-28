<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'is_completed',
        'due_date',
    ];

    // タスクは1つのプロジェクトに属する
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}