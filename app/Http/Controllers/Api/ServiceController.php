<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('typeService')->get();
        return $this->sendResponse($services, 'Services récupérés avec succès.');
    }

    public function show(Service $service)
    {
        $service->load(['typeService', 'serviceOffres']);
        return $this->sendResponse($service, 'Détails du service récupérés avec succès.');
    }

    public function offres(Service $service)
    {
        $offres = $service->serviceOffres;
        return $this->sendResponse($offres, 'Offres du service récupérées avec succès.');
    }
}
