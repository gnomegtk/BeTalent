<?php

namespace App\Http\Controllers;

use App\Models\Gateway;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Gateways", description="Gateway management")
 */
class GatewayController extends Controller
{
    /**
     * @OA\Patch(
     *   path="/api/gateways/{id}/activate",
     *   summary="Activate gateway",
     *   tags={"Gateways"},
     *   @OA\Response(response=200, description="Gateway activated")
     * )
     */
    public function activate(Gateway $gateway)
    {
        $gateway->update(['is_active' => true]);
        return response()->json($gateway, 200);
    }

    /**
     * @OA\Patch(
     *   path="/api/gateways/{id}/priority",
     *   summary="Update gateway priority",
     *   tags={"Gateways"},
     *   @OA\Response(response=200, description="Gateway priority updated")
     * )
     */
    public function updatePriority(Request $request, Gateway $gateway)
    {
        $gateway->update(['priority' => $request->input('priority', 1)]);
        return response()->json($gateway, 200);
    }
}
