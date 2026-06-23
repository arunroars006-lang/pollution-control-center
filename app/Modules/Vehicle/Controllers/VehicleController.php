<?php

namespace App\Modules\Vehicle\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Modules\Vehicle\Services\VehicleService;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function __construct(private VehicleService $service) {}

    public function index(Request $request)
    {
        $filters  = $request->only(['search', 'fuel_type', 'vehicle_type']);
        $vehicles = $this->service->list($filters);
        $stats    = $this->service->stats();

        return view('modules.vehicles.index', compact('vehicles', 'filters', 'stats'));
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load('pollutionTests.center', 'pollutionTests.testedBy');

        return view('modules.vehicles.show', compact('vehicle'));
    }

    /**
     * AJAX lookup by registration number (used in test entry form).
     */
    public function lookup(Request $request)
    {
        $reg     = $request->query('reg', '');
        $vehicle = $this->service->findByRegistration($reg);

        if (! $vehicle) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'             => true,
            'id'                => $vehicle->id,
            'registration_number' => $vehicle->registration_number,
            'vehicle_type'      => $vehicle->vehicle_type,
            'fuel_type'         => $vehicle->fuel_type,
            'make'              => $vehicle->make,
            'model'             => $vehicle->model,
            'year_of_manufacture' => $vehicle->year_of_manufacture,
            'emission_standard' => $vehicle->emission_standard,
            'owner_name'        => $vehicle->owner_name,
            'owner_phone'       => $vehicle->owner_phone,
        ]);
    }
}
