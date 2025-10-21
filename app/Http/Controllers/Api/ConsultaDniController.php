<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ConsultaDniController extends Controller
{
    public function buscar(Request $request)
    {
        $request->validate([
            'dni' => 'required|digits:8',
        ]);

        $dni = $request->input('dni');
        $token = config('services.keys.apis_net_pe.token');

        $response = Http::withToken($token)
            ->get("https://api.apis.net.pe/v1/dni", [
                'numero' => $dni,
            ]);

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json([
            'error' => 'No se pudo obtener la información del DNI.',
            'status' => $response->status(),
        ], $response->status());
    }
}
