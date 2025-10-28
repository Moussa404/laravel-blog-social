<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function show(){
        $notifications = Auth::user()->notifications();
        return view('notifications', compact('notifications'));
    }
}
