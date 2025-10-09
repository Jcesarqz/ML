<?php

namespace App\Http\Controllers;

class CollaboratorsController extends Controller
{
    public function users() { return view('collaborators.users'); }
    public function clientProvider() { return view('collaborators.client_provider'); }
}

