<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 * version="1.0.0",
 * title="BeTalent Payment API",
 * description="Multi-gateway payment management system documentation. Designed for high-performance and secure transaction handling.",
 * @OA\Contact(email="dev@betalent.tech")
 * )
 * * @OA\SecurityScheme(
 * securityScheme="bearerAuth",
 * type="http",
 * scheme="bearer",
 * bearerFormat="JWT",
 * description="Enter your Bearer token in the field below to authenticate requests."
 * )
 * * @OA\Components(
 * @OA\Response(
 * response="UnauthorizedError",
 * description="Unauthenticated - Valid Bearer token is missing or invalid",
 * @OA\JsonContent(
 * @OA\Property(property="message", type="string", example="Unauthenticated.")
 * )
 * ),
 * @OA\Response(
 * response="ForbiddenError",
 * description="Forbidden - User does not have the required permissions",
 * @OA\JsonContent(
 * @OA\Property(property="message", type="string", example="This action is unauthorized.")
 * )
 * )
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}