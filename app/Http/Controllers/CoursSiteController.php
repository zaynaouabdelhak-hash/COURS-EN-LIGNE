<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
class CourseSiteController extends Controller
{
    public function home()
    {
        return view('home');
    }
    public function courses()
    {
        return view('courses');
    }
    public function contact()
    {
        return view('contact');
    }
}
