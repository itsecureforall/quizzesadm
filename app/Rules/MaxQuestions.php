<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use InvalidArgumentException;
use Throwable;
use TypeError;

class MaxQuestions implements ValidationRule
{
    public function __construct(
        protected int $sum = 100,
        protected int $genericNumber = 0

    ) {
        if ($this->sum < 0) {
            throw new InvalidArgumentException('The $sum must be a value greater than 0.');
        }

    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        $array = collect($value);
        try {
            if ($this->genericNumber === 0)
            {
                $fail('Créez des questions spécifiques aux sections pour utiliser cette fonctionnalité');
            }else{
                if ($array->sum() + $this->genericNumber > $this->sum) {

                    $fail('La somme des valeurs ne doit pas dépassée '.$this->sum );
                }
            }
        }catch(Throwable $e){
            report($e);
        }
    }
}
