<?php

declare(strict_types=1);

namespace App\Unit\Abstract;

use App\Util\Abstract\Interface\CommandQueryInterface;
use App\Util\Helper\ErrorHelper;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Service\Attribute\Required;

class CustomAbstractController extends AbstractController
{
    protected ValidatorInterface $validator;

    #[Required]
    public function setValidator(ValidatorInterface $validator): void
    {
        $this->validator = $validator;
    }

    protected function validate(CommandQueryInterface $commandQuery): array
    {
        $messages = [];

        $errors = $this->validator->validate($commandQuery);
        if ($errors->count() > 0) {
            $messages = ErrorHelper::getErrors($errors->getIterator());
        }

        return $messages;
    }
}
