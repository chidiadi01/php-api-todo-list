<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifications extends Model
{
    protected $fillable = [];

    public function notificationOwner(){
        $this->belongsTo(User::class,'user_id');
    }

    public function associatedList() {
         $this->belongsTo(TodoList::class,'todo_list_id');
    }
}
