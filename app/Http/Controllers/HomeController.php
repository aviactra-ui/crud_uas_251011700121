<?php

namespace App\Http\Controllers;

use App\Models\Dessert;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function katalog()
    {
        $desserts = Dessert::latest()->get();

        return view('katalog', compact('desserts'));
    }

    public function show(Dessert $dessert)
    {
        return view('detail', compact('dessert'));
    }
}

