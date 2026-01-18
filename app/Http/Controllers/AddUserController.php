<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\usersdata; // modal


class AddUserController extends Controller
{
      function addUser(Request $request){
$request->validate([
    'name'=> 'required',
    'email'=>'required|email|unique:usersdata,email',
    'password'=>'required|min:8'
  ]);

      $user = new usersdata();
      $user->name = $request->name;
      $user->email = $request->email;
      $user->password = Hash::make($request->password);
      $user->save();
     return  redirect('/login');
    }
}
