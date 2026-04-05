<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

interface BaseDto
{
    public static function fromApiRequest(FormRequest $data);
    public static function fromModel(Model $model): static;

    public static function toArray(Model $model): array;
}
