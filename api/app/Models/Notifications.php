<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifications extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'todo_list_id', 'type', 'title', 'message', 'is_read'];

    public function notificationOwner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function associatedList()
    {
        return $this->belongsTo(TodoList::class, 'todo_list_id');
    }
}
