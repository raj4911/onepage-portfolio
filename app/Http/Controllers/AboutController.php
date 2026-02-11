<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\About;
use App\Models\Testimonial;
use App\Models\Stat;

class AboutController extends Controller
{
    public function index()
    {
        
        $skills = Skill::all();
        $abouts = About::all();
        $stats = Stat::all(); 
        $testimonials = Testimonial::all();
        return view('front.about', compact( 'skills','testimonials','abouts','stats'));
    }
}
