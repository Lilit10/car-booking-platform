<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class WorkerPositionNotFoundException extends NotFoundHttpException
{
    public function __construct(string $message)
    {
        parent::__construct($message, null, Response::HTTP_NOT_FOUND);
    }
}
