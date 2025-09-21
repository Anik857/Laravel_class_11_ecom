<?php

namespace App\Http\Controllers\Backend\UserProfile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserProfileUpdateController extends Controller
{
    //* PROFILE UPDATE INDEX
    public function index()
    {
        return view("backend.profile.index");
    }

    //*PROFILE INFO UPDATE
    public function userInfoUpdate(Request $request){
        dd($request->all());
    }



}
