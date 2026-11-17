<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TarifZona;

class TarifController extends Controller
{
    public function index()
    {
        return view('admin.tarif.index', ['tarifs' => TarifZona::orderBy('zona')->get()]);
    }
}
