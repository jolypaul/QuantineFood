<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreCommandeRequest;
use App\Services\CommandeService;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class CommandeController extends Controller
{
   public function store(StoreCommandeRequest $request, CommandeService $service)
    {
        $commande = $service->creerCommande($request->validated(), Auth::user());

        return response()->json([
            'message' => 'Commande enregistrée avec succès.',
            'commande' => $commande
        ], 201);
    }
}
