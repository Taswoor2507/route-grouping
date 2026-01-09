<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RouteGrouping extends Controller
{
    public function getUser(){
        return "THis is get user route" ; 
    }

    public function updateUser(){
        return "this is update user route";
    }

    public function deleteUser(){
        return "This is delete user route";
    }
}
