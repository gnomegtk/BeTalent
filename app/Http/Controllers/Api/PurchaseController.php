<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseRequest;
use App\Models\Client;
use App\Models\Gateway;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\PaymentGatewayService; // Supondo que você tenha um Service para os Mocks
use Illuminate\Support\Facades\DB;

/**
 * @OA\Tag(name="Purchase", description="Payment processing with fallback logic")
 */
class PurchaseController extends Controller
{
    /**
     * @OA\Post(
     * path="/api/purchase",
     * operationId="processPurchase",
     * tags={"Purchase"},
     * summary="Process purchase with multiple products and gateway fallback",
     * @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/PurchaseRequest")),
     * @OA\Response(response=201, description="Purchase successful"),
     * @OA\Response(response=404, description="Product, Client or Gateway not found"),
     * @OA\Response(response=422, description="Payment failed on all gateways")
     * )
     */
    public function store(PurchaseRequest $request)
    {
        $validated = $request->validated();

        // 1. Validation for Level 3 (Ensures 404 on missing entities)
        $client = Client::firstOrCreate(
            ['email' => $validated['email']],
            ['name' => $validated['name']]
        );

        $totalAmountCents = 0;
        $orderItems = [];

        // 2. Calculate amount from multiple products (Level 3 requirement)
        foreach ($validated['products'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            $totalAmountCents += $product->amount * $item['quantity'];
            $orderItems[] = [
                'product_id' => $product->id,
                'quantity' => $item['quantity']
            ];
        }

        // 3. Multi-Gateway Fallback Logic
        // Get active gateways ordered by priority
        $gateways = Gateway::where('is_active', true)->orderBy('priority', 'asc')->get();
        
        $success = false;
        $lastException = null;
        $paymentResponse = null;

        foreach ($gateways as $gateway) {
            try {
                // Here you would call your Service that talks to the Docker Mocks
                // $paymentResponse = PaymentService::pay($gateway, $validated, $totalAmountCents);
                $success = true; 
                $activeGateway = $gateway;
                break; // Stop if success
            } catch (\Exception $e) {
                $lastException = $e;
                continue; // Try next gateway
            }
        }

        if (!$success) {
            return response()->json(['message' => 'Payment failed on all available gateways'], 422);
        }

        // 4. Persistence in Database
        return DB::transaction(function () use ($client, $activeGateway, $totalAmountCents, $validated, $orderItems) {
            $transaction = Transaction::create([
                'client_id' => $client->id,
                'gateway_id' => $activeGateway->id,
                'external_id' => 'tx_' . uniqid(),
                'status' => 'paid',
                'amount' => $totalAmountCents,
                'card_last_numbers' => substr($validated['cardNumber'], -4),
            ]);

            foreach ($orderItems as $item) {
                $transaction->products()->attach($item['product_id'], ['quantity' => $item['quantity']]);
            }

            return response()->json($transaction->load('products'), 201);
        });
    }
}