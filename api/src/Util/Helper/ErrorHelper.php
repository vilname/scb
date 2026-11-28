<?php

declare(strict_types=1);

namespace App\Util\Helper;

use Symfony\Component\Validator\ConstraintViolation;
use ArrayIterator;

class ErrorHelper
{
    public static function getErrors(ArrayIterator $errorsIterator): array
    {
        /** @var ConstraintViolation[] $errors */
        $errors = iterator_to_array($errorsIterator);

        $errorMessages = [];

        foreach ($errors as $error) {
            $errorMessages[$error->getPropertyPath()] = $error->getMessage();
        }

        return $errorMessages;
    }
}
