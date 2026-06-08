<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TypeService;

class TypeServiceController extends Controller
{
    public function index()
    {
        $types = TypeService::all();
        return $this->sendResponse($types, 'Types de service récupérés avec succès.');
    }
}
