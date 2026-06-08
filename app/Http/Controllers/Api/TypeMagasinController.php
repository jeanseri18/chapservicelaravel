<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TypeMagasin;

class TypeMagasinController extends Controller
{
    public function index()
    {
        $types = TypeMagasin::all();
        return $this->sendResponse($types, 'Types de magasin récupérés avec succès.');
    }
}
