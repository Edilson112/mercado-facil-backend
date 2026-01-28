<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidDate implements Rule
{
    public function passes($attribute, $value)
    {
        if (strpos($value, '/') !== false) {
            $dateArray = explode('/', $value);
            if (count($dateArray) == 3) {

                list($day, $month, $year) = $dateArray;
                return checkdate((int)$month, (int)$day, (int)$year);
            }
        }

    }

    public function message()
    {
        return 'A :attribute não é uma data válida no formato dd/mm/aaaa.';
    }
}
