<?php

namespace App\Http\Controllers;

class ConfigController extends Controller
{
    public function cartera() { return view('config.cartera'); }
    public function control() { return view('config.control'); }
    public function cargo() { return view('config.cargo'); }
    public function modalidad() { return view('config.modalidad'); }
    public function feriados() { return view('config.feriados'); }
    public function empresa() { return view('config.empresa'); }

    public function ubigeo() { return view('config.ubigeo'); }
}
