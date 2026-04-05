<?php

namespace App\Http\Controllers;

use App\DTOs\UserDto;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use App\Services\UserServices;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class AuthenticableController extends Controller
{
    public function __construct(private UserServices $userServices)
    {
        //Dependency property promotion
    }

    #[OA\Post(
        path: '/auth/register',
        summary: 'Register a new user',
        tags: ['Auth'],
        operationId: 'registerUser'

    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'email', 'password', 'phone_number'],
            properties: [
                new OA\Property(property: 'name', type: 'string',  example: 'Alice Doe'),
                new OA\Property(property: 'email', type: 'string',  format: 'email', example: 'alice@example.com'),
                new OA\Property(property: 'password', type: 'string',  format: 'password', example: 'secret123'),
                new OA\Property(property: 'phone_number', type: 'string',  example: '09028219549'),
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'User created successfully',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'success', type: 'boolean', example: true),
                new OA\Property(property: 'message', type: 'string',  example: 'User Created Successfully'),
                new OA\Property(
                    property: 'data',
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id',    type: 'integer', example: 1),
                        new OA\Property(property: 'name',  type: 'string',  example: 'Alice Doe'),
                        new OA\Property(property: 'email', type: 'string',  example: 'alice@example.com'),
                    ]
                ),
            ]
        )
    )]
    #[OA\Response(response: 422, description: 'Validation error')]
    public function RegisterUser(RegisterUserRequest $registerUserRequest)
    {

        $UserDto = UserDto::fromApiRequest($registerUserRequest); // creating an instance
        $user = $this->userServices->createUser($UserDto);
        return $this->successResponse($user, "User Created Succesfully", "201");
        // return response()->json(["user"=>$user,"success"=>true,"message"=>"Registration succcessful"]);

    }
    #[OA\Post(
        path: '/auth/login',
        summary: 'Login user',
        tags: ['Auth'],
        operationId: 'loginUser'
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'alice@example.com'),
                new OA\Property(property: 'password', type: 'string', format: 'password', example: 'secret123'),
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Login successful',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'success', type: 'boolean', example: true),
                new OA\Property(property: 'message', type: 'string', example: 'Login Successful'),
                new OA\Property(
                    property: 'data',
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'access_token', type: 'string', example: 'token_here'),
                    ]
                ),
            ]
        )
    )]
    #[OA\Response(response: 401, description: 'Invalid credentials')]


    public function login(LoginRequest $request)
    {
        $crendentials =  $request->only('email', 'password');
        $user =  User::where('email', '=', ($request->input('email')))->first();
        // dd($user);
        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return $this->errorResponse("Invalid credentials", "401");
        }
        $user->tokens()->where('name', 'auth_token')->delete();
        //issue new token
        $token =  $user->createToken('auth_token', [], now()->addMinutes(2))->plainTextToken;
        return  $this->successResponse(["access_token" => $token], "Login Successful", 200);
    }

    #[OA\Post(
        path: '/auth/logout',
        summary: 'Logout user',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        operationId: 'logoutUser'
    )]
    #[OA\Response(
        response: 204,
        description: 'Logout successful'
    )]
    #[OA\Response(response: 401, description: 'Unauthenticated')]


    public function logout()
    {

        $logedInUser = auth()->user();

        if (!$logedInUser) {
            return $this->errorResponse("Unauthenticated", "401");
        }

        auth()->user()->currentAccessToken()->delete();
        return $this->successResponse(null, "Logout Successful", Response::HTTP_NO_CONTENT);
    }
}
