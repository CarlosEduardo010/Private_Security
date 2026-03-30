<?php

namespace App\Http\Controllers\Catalogos;

use App\Http\Controllers\Controller;

class CatalogosIndex extends Controller
{
    public function index()
    {
        return view('catalogos.index');
    }
}
