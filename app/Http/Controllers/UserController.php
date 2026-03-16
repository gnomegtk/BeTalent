<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Users", description="User management endpoints")
 */
class UserController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/users",
     * summary="List all users",
     * tags={"Users"},
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Successful operation",
     * @OA\JsonContent(type="array", @OA\Items(type="object"))
     * ),
     * @OA\Response(response=401, description="Unauthenticated"),
     * @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function index()
    {
        return response()->json(User::all(), 200);
    }
}