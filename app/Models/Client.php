<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *   schema="Client",
 *   description="Client entity",
 *   @OA\Property(property="name", type="string"),
 *   @OA\Property(property="email", type="string")
 * )
 */
class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
    ];
}
