<?php

namespace App\Http\Controllers;

use App\Models\Kerusakan;
use App\Models\TempatServis;

class HomeController extends Controller
{
    public function index()
    {
        $kerusakan = Kerusakan::all();
        $tempatServis = TempatServis::all();
        return view('home', compact('kerusakan', 'tempatServis'));
    }
}
