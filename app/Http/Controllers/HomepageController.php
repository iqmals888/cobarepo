<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomepageController extends Controller
{
    Public function index(){
        return view('homepage');
    }
}
