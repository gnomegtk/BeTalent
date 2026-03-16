<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *   schema="Gateway",
 *   description="Payment gateway entity",
 *   @OA\Property(property="name", type="string"),
 *   @OA\Property(property="is_active", type="boolean"),
 *   @OA\Property(property="priority", type="integer")
 * )
 */
class Gateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active',
        'priority',
    ];
}
