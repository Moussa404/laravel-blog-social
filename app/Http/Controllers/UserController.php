<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    function settings(){
        return view('users.settings');
    } 

    function updatePrivacy(Request $request){
        $fields = $request->validate([
            'privacy' => ['required', 'in:public,private']
        ]);

        $user = Auth::user();
        $user->update($fields);
        return redirect()->route('settings')->with('success', 'Privacy updated successfully!');
    }
}
