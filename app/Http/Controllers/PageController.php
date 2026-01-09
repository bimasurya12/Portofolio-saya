<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function services()
    {
        return view('experience');
    }
    
    public function skill()
    {
        return view('skill');
    }
    public function project()
    {
        return view('project');
    }
}

