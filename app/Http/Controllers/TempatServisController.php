<?php

namespace App\Http\Controllers;

use App\Models\TempatServis as TempatServisModel;

class TempatServisController extends Controller
{
    public function index()
    {
        $tempatServis = TempatServisModel::all();
        return view('tempat-servis', compact('tempatServis'));
    }
}
