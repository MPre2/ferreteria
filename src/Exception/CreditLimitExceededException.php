<?php
declare(strict_types=1);

namespace App\Exception;

use Cake\Http\Exception\BadRequestException;

class CreditLimitExceededException extends BadRequestException
{
}
