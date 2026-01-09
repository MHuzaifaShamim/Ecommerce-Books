<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class homeController extends Controller
{
    public function indexfunction(){
        return view('backend.index');
    }
    // public function indexfunction2(){
    //     return view('employee.dashboard');
    // }
}
