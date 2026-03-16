<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 * schema="PurchaseRequest",
 * required={"client_id", "gateway_id", "cardNumber", "cvv", "products"},
 * @OA\Property(property="client_id", type="integer", example=1),
 * @OA\Property(property="gateway_id", type="integer", example=1),
 * @OA\Property(property="cardNumber", type="string", example="5569000000006063"),
 * @OA\Property(property="cvv", type="string", example="123"),
 * @OA\Property(
 * property="products",
 * type="array",
 * @OA\Items(
 * @OA\Property(property="product_id", type="integer", example=1),
 * @OA\Property(property="quantity", type="integer", example=2)
 * )
 * )
 * )
 */
class PurchaseRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'client_id' => 'required|integer',
            'gateway_id' => 'required|integer',
            'cardNumber' => 'required|string|size:16',
            'cvv' => 'required|string|min:3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|integer',
            'products.*.quantity' => 'required|integer|min:1',
        ];
    }
}