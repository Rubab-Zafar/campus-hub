<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'title' => 'Welcome to Campus Hub',
            'tagline' => 'Connect, Learn and Grow Together'
        ]);
    }

    public function about()
    {
        return view('about', [
            'title' => 'About Our Club'
        ]);
    }

    public function contact()
    {
        return view('contact', [
            'title' => 'Contact Us'
        ]);
    }
}