<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\usersdata;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{  
   


     function signUp(){
       return view('auth.signUp');
     }

   public function login(Request $request)
{
    ///Validate input
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|min:8|max:20'
    ]);

    // Find user by email
    $user = usersData::where('email', $request->email)->first();

    // Check user exists 
      if (!$user) {
        return back()->withErrors([
          'email'=>'Email not found'
          ])->withInput();
    }
    // & password match
     if (!Hash::check($request->password, $user->password)) {
        return back()->withErrors([
          'password'=>'Incorrect password'
          ])->withInput();
    }h

    // Store username in session
    $request->session()->put('user', $user->name);

    // Redirect
    return redirect('/');
}

    function logOut(){
      session()->pull('user');
      return redirect('/');
    }

}
