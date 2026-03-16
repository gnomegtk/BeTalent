<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Products", description="Product administration and catalog management")
 */
class ProductController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/products",
     * operationId="getProducts",
     * tags={"Products"},
     * summary="List all products",
     * description="Returns a complete list of all products available in the system.",
     * @OA\Response(
     * response=200, 
     * description="Successful operation",
     * @OA\JsonContent(type="array", @OA\Items(type="object"))
     * ),
     * @OA\Response(response=500, description="Internal Server Error")
     * )
     */
    public function index()
    {
        return response()->json(Product::all(), 200);
    }

    /**
     * @OA\Post(
     * path="/api/products",
     * operationId="storeProduct",
     * tags={"Products"},
     * summary="Create a new product",
     * description="Creates a new product record. Only authorized administrators can perform this action.",
     * security={{"bearerAuth":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"name", "amount"},
     * @OA\Property(property="name", type="string", example="Webcam 4K"),
     * @OA\Property(property="amount", type="integer", description="Value in cents (e.g., 25000 = 250.00)", example=25000)
     * )
     * ),
     * @OA\Response(
     * response=201, 
     * description="Product created successfully"
     * ),
     * @OA\Response(
     * response=401, 
     * ref="#/components/responses/UnauthorizedError"
     * ),
     * @OA\Response(
     * response=403, 
     * ref="#/components/responses/ForbiddenError"
     * ),
     * @OA\Response(
     * response=422, 
     * description="Unprocessable Entity - Validation failed"
     * ),
     * @OA\Response(
     * response=500, 
     * description="Internal Server Error - Check CSRF settings or server logs"
     * )
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|integer|min:1'
        ]);

        $product = Product::create($data);
        return response()->json($product, 201);
    }
}