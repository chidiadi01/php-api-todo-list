<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TodoItem extends Model
{
    protected $fillable = [
        'todo_list_id',
        'title',
        'description',
        'completed',
    ];

    public function todoList()
    {
        $this->belongsTo(TodoList::class,'id');
    }
}
