<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TodoShares extends Model
{
    protected $fillable = [
        'todo_list_id',
        'shared_with_id',
    ];

    public function listShared() {
        $this->belongsTo(TodoList::class,'todo_list_id');
    }

    public function sharedTo(){
        $this->belongsTo(User::class,'shared_with_id');
    }


}
