<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hero;

class HomeController extends Controller
{
    public function index()
    {
        $heroes = Hero::all();
        return view('front.home', compact('heroes'));
    }
}
