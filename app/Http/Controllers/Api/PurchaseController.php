<?php

namespace App\Http\Controllers\Api;

use App\Events\PurchaseMade;
use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function store(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        $purchase = $user->purchases()->create([
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
        ]);

        PurchaseMade::dispatch($user, $purchase);

        return response()->json([
            'message' => 'Purchase recorded successfully',
            'purchase' => $purchase,
        ], 201);
    }

    public function index(User $user): JsonResponse
    {
        $purchases = $user->purchases()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($purchases);
    }
}
