<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsersController extends Controller
{
    //
        function contactShow(){
      return view('contact');
    }

    function contactData(Request $request){
      $request->validate([
                  'name' => 'required',
                  'email' => 'required|email',
        ]);
         
        return view('contact', [
    'contactData' => $request->only(['name', 'email', 'comment'])
        ]);
    }
}
