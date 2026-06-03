<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboradController extends Controller
{
    public function dashborad(){
        return view('pages.dashborad');
    }
}
