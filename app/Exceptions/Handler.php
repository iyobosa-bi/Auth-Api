<?php

namespace App\Exceptions;

use App\Traits\ApiResponseTraits;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log ;
use Symfony\Component\HttpFoundation\Response as HttpFoundationResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

class Handler extends Exception
{
    use ApiResponseTraits;


    public function modelNotFound(ModelNotFoundException $e){
        return $this->notFoundResponse('Resource not found');
    }

    public function routeNotFound(NotFoundHttpException $e){
        Log::error('Route not found: '.$e->getMessage());
        return $this->errorResponse($e->getMessage(),404);
    }

     public function unauthenticated(AuthenticationException $e): \Illuminate\Http\JsonResponse
    {
        return $this->unauthorizedResponse('Unauthenticated');
    }

    public function methodNotAllowed(MethodNotAllowedHttpException $e): \Illuminate\Http\JsonResponse
    {
        Log::error('Method not allowed: '.$e->getMessage(),["error"=>$e->getMessage()]);
        return $this->errorResponse($e->getMessage(), HttpFoundationResponse::HTTP_METHOD_NOT_ALLOWED);
    }

    public function tooManyRequests(TooManyRequestsHttpException $e): \Illuminate\Http\JsonResponse
    {
        return $this->errorResponse($e->getMessage(), 429);
    }


}
