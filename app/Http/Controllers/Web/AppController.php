<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function index()
    {
        return view('inicio');
    }

    public function clientes()
    {
        return view('clientes');
    }

    public function citas()
    {
        return view('citas');
    }
}
