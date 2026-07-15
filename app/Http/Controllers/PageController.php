<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function adminhome(){
        return view("admin.home");
    }

    public function renterhome(){
        return view("renter.home");
    }
}
