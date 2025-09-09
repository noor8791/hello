<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\post;

class userController extends Controller
{
    public function login(){
        return view("login");
    }

    public function loginchack(Request $request){
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);

        if(Auth::attempt($credentials)){
            return redirect()->route("deshboard");
        }else{
            return "No mach user Email and password";
        }
    }

    public function deshboard(){
        if(Gate::allows("isAdmin")){
            return view("deshboard");
        }elseif(Gate::allows("isread")){
            return redirect()->route("inner");
        }else{
            return "Access denid";
        }
    }

    public function inner(){
        return view("inner");
    }

    public function other(int $userprofileid){
      if(Gate::allows("user-profile",$userprofileid)){
        $user = User::findorfail($userprofileid);
        return view("other",["user"=>$user]);
      }else{
        return redirect()->route("login");
      }
    }

    public function postpage(){
        $user = post::where("user_id",Auth::id())->get();
        return view("post",["user"=>$user]);
    }

    public function logout(){
        Auth::logout();
        return redirect()->route("login");
    }
}
