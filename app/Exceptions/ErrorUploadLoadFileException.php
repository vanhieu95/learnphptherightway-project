<?php

declare(strict_types = 1);

namespace App\Exceptions;

class ErrorUploadLoadFileException extends \Exception
{
    protected $message = 'Error while uploading your file.';
}