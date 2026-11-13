<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NearbyMachinesRequest;
use App\Http\Resources\Api\V1\VendingMachineResource;
use Illuminate\Http\Request;
use App\Models\VendingMachine;

class VendingMachineController extends Controller
{
    public function index(NearbyMachinesRequest $request) 
    {
        $machines = VendingMachine::query()
        ->with('company')
        ->active()
        ->nearby(
            $request->float('lat'),
            $request->float('lng'),
            $request->integer('radius', 200),
        )
        ->when($request->filled("drinks"), fn($q)=> $q->sells($request->input("drinks")))
        ->limit(50)
        ->get();
        return VendingMachineResource::collection($machines);
    }
}
