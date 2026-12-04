<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index()
    {
        return view('catalog.index', [
            'banners' => config('banners'),
            'products' => config('products'),
        ]);
    }
}
