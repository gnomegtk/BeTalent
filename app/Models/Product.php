<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *   schema="Product",
 *   description="Product entity",
 *   @OA\Property(property="name", type="string"),
 *   @OA\Property(property="amount", type="integer", description="Price in cents")
 * )
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'amount',
    ];
}
