<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    /**
     * Show all notifications
     */

    public function index(){
        return response()->json(['message' => 'All the notifications!']);
    }

    /**
     * Display the specified notification.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Mark a notification or all of them as read
     */

    public function patch(String $notificationId){
        return response()->json(['message'=> 'The notificantions have beed marked read', "id"=> $notificationId]);
    }
}
