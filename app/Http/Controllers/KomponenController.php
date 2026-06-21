<?php

namespace App\Http\Controllers;

use App\Models\Kerusakan;

class KomponenController extends Controller
{
    public function index()
    {
        $kerusakan = Kerusakan::all();
        return view('komponen', compact('kerusakan'));
    }
}
