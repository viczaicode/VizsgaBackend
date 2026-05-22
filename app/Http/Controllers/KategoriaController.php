<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriaController extends Controller
{
    public function index() {
        return Kategoria::with('kategoria')->get();
    }
}
