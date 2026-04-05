<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponseTraits;
use OpenApi\Attributes as OA;

#[OA\Info(title: "Test API", version: "1.0.0", description: "Auth API documentation")]
#[OA\PathItem(path: "/")]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
#[OA\Parameter(
    name: 'Accept',
    in: 'header',
    required: true,
    schema: new OA\Schema(type: 'string', default: 'application/json')
)]
#[OA\Parameter(
    name: 'Content-Type',
    in: 'header',
    required: true,
    schema: new OA\Schema(type: 'string', default: 'application/json')
)]
abstract class Controller
{
    use  ApiResponseTraits;
}
