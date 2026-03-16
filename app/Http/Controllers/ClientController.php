<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Clients", description="Client management endpoints")
 */
class ClientController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/clients",
     * summary="List all clients",
     * tags={"Clients"},
     * @OA\Response(
     * response=200,
     * description="Successful operation",
     * @OA\JsonContent(type="array", @OA\Items(type="object"))
     * ),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index()
    {
        return response()->json(Client::all(), 200);
    }
}