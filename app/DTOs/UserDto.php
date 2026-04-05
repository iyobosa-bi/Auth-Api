<?php

namespace App\DTOs;

use App\BaseDto;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class UserDto implements BaseDto
{
    // public ?int $ids;
    // public string $names;
    // public string $emails;
    // public string $phone_numbers;
    // public string $passwords ;
    // public ?string $pins;
    // public Carbon $created_ats;
    // public Carbon $updated_ats;

    public function __construct(
        public readonly ?int $id =  null,
        public readonly string $name,
        public readonly string $email,
        public readonly string $phone_number,
        public readonly string $password,
        public readonly ?string $pin = null,
        public readonly ?Carbon $created_at = null,
        public readonly ?Carbon $updated_at = null,
    )
    {

    }

    public static function fromApiRequest(FormRequest $request): static
    {
        $userDto  =  new UserDto(id:null, name:$request->input('name'), email:$request->input('email'), phone_number:$request->input('phone_number'), password:$request->input('password'));
        return $userDto;
    }

    public static function fromModel(Model $model): static
    {
        $userDto =  new UserDto(id:$model->id, name:$model->name, email:$model->email, phone_number:$model->phone_number, password:$model->password, pin:$model->pin, created_at:$model->created_at, updated_at:$model->updated_at);

        return $userDto;
    }

    public static function toArray(Model $model):array
    {
        return [
            'id' => $model->id,
            'name' => $model->name,
            'email' => $model->email,
            'phone_number' => $model->phone_number,
            'password' => $model->password,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
        ];
    }
}
