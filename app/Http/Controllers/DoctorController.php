<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\JsonResponse;

class DoctorController extends Controller
{

    // Display clients data to doctor
    public function index(): JsonResponse
    {
        $clients = Client::all();
        return response()->json([
            'success' => true,
            'data' => $clients,
            'message' => 'Clients retrieved successfully.'
        ]);
    }
}
