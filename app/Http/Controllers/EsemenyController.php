<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EsemenyController extends Controller
{
    public function index() {
        return Esemeny::with('kategoria')->get();
    }
}
