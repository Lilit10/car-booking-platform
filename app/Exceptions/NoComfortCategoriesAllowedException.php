<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class NoComfortCategoriesAllowedException extends HttpException
{
    public function __construct(string $message)
    {
        parent::__construct(Response::HTTP_FORBIDDEN, $message);
    }
}
