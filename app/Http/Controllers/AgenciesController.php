<?php

namespace App\Http\Controllers;

class AgenciesController extends Controller
{
    public function index()
    {
        return view('agencies.index');
    }

    public function aporte()
    {
        return view('agencies.aporte');
    }

    public function capital()
    {
        return view('agencies.capital');
    }
}

