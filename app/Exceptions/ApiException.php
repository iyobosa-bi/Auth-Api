<?php

namespace App\Exceptions;

use App\Traits\ApiResponseTraits;
use Exception;

class ApiException extends Exception
{
    use  ApiResponseTraits;

    
}
