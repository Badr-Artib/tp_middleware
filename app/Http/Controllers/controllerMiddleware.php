<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class controllerMiddleware extends Controller
{
    function profil() {
        return view('profil');
    }

    function home() {
        return view('home');
    }

    function login() {
        return view('login');
    }
}
