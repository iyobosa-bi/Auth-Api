<?php

namespace App\Services;

use App\DTOs\UserDto;
use App\Models\User;

class UserServices
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createUser(UserDto $userDto)
    {

        $createdUser = User::create(["name" => $userDto->name, "email" => $userDto->email, "password" => $userDto->password, "phone_number" => $userDto->phone_number]);

        return $createdUser;
    }
}
